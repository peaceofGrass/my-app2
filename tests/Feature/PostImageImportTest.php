<?php

use App\Models\PostImage;
use App\Models\User;
use App\Support\RemoteImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    // Resolve every host to a public address unless a test says otherwise; no real DNS.
    $this->partialMock(RemoteImage::class, function ($mock) {
        $mock->shouldReceive('resolve')->andReturnUsing(
            fn (string $host) => str_ends_with($host, '.internal') ? [] : ['93.184.216.34'],
        );
    });
});

function pngBytes(): string
{
    return UploadedFile::fake()->image('x.png', 4, 4)->getContent();
}

test('users can import an image from another site', function () {
    Http::fake(['https://images.example.com/*' => Http::response(pngBytes(), 200, ['Content-Type' => 'image/png'])]);
    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson('/post-images/import', [
        'url' => 'https://images.example.com/photos/sunny%20day.png?w=800',
    ]);

    $image = PostImage::sole();

    $response->assertCreated()->assertExactJson(['id' => $image->id, 'url' => $image->url]);
    expect($image)
        ->user_id->toBe($user->id)
        ->post_id->toBeNull()
        ->original_name->toBe('sunny-day.png')
        ->mime_type->toBe('image/png');
    expect($image->file_path)->toStartWith('post-images/')->toEndWith('.png');
    Storage::disk('public')->assertExists($image->file_path);
});

test('imports follow redirects to public hosts', function () {
    Http::fake([
        'https://example.com/img' => Http::response('', 302, ['Location' => 'https://cdn.example.com/a.png']),
        'https://cdn.example.com/a.png' => Http::response(pngBytes()),
    ]);

    $this->actingAs(User::factory()->create())
        ->postJson('/post-images/import', ['url' => 'https://example.com/img'])
        ->assertCreated();

    expect(PostImage::count())->toBe(1);
});

test('imports refuse internal addresses, also behind a redirect', function (string $url) {
    Http::fake([
        'https://example.com/*' => Http::response('', 302, ['Location' => 'http://db.internal/secret.png']),
        '*' => Http::response(pngBytes()),
    ]);

    $this->actingAs(User::factory()->create())
        ->postJson('/post-images/import', ['url' => $url])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('url');

    expect(PostImage::count())->toBe(0);
})->with([
    'internal host' => 'http://db.internal/a.png',
    'redirect to internal host' => 'https://example.com/a.png',
    'non-web port' => 'http://images.example.com:6379/a.png',
]);

test('the real resolver refuses loopback and private addresses', function (string $host) {
    expect((new RemoteImage)->resolve($host))->toBe([]);
})->with(['127.0.0.1', '10.0.0.5', '192.168.1.10', '169.254.169.254', '[::1]', 'localhost']);

test('imports must be images', function () {
    Http::fake(['*' => Http::response('<html>not an image</html>', 200, ['Content-Type' => 'image/png'])]);

    $this->actingAs(User::factory()->create())
        ->postJson('/post-images/import', ['url' => 'https://example.com/a.png'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('url');

    expect(PostImage::count())->toBe(0);
});

test('imports need an http url', function (string $url) {
    $this->actingAs(User::factory()->create())
        ->postJson('/post-images/import', ['url' => $url])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('url');
})->with(['file:///etc/passwd', 'ftp://example.com/a.png', 'not a url']);

test('guests cannot import editor images', function () {
    $this->postJson('/post-images/import', ['url' => 'https://example.com/a.png'])->assertUnauthorized();

    expect(PostImage::count())->toBe(0);
});

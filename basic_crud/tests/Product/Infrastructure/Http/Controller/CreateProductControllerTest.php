<?php

declare(strict_types=1);

namespace Test\Product\Infrastructure\Http\Controller;

use App\Product\Domain\Repository\ProductRepositoryInterface;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Uid\Ulid;
use Test\Product\Domain\ProductBuilder;

final class CreateProductControllerTest extends WebTestCase
{
    public function test_it_creates_a_product(): void
    {
        $client = static::createClient();
        $product = (new ProductBuilder())->build();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => $product->id()->value, 'name' => $product->name()->value, 'price' => $product->price()->value])
        );

        $this->assertResponseStatusCodeSame(201);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals($product->name()->value, $body['data']['name']);
        $this->assertEquals($product->price()->value, $body['data']['price']);
        $this->assertEquals($product->id()->value, $body['data']['id']);
    }

    public function test_it_points_the_location_header_at_the_new_product(): void
    {
        $client = static::createClient();
        $product = (new ProductBuilder())->build();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => $product->id()->value, 'name' => $product->name()->value, 'price' => $product->price()->value])
        );

        $this->assertResponseStatusCodeSame(201);
        $this->assertEquals(
            '/api/products/' . $product->id()->value,
            $client->getResponse()->headers->get('Location')
        );
    }

    public function test_it_returns_400_on_missing_name(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => (string) new Ulid(), 'price' => 29.99])
        );

        $this->assertResponseStatusCodeSame(400);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('validation_failed', $body['error']['code']);
    }

    public function test_it_returns_400_on_invalid_JSON(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            'missing JSON'
        );

        $this->assertResponseStatusCodeSame(400);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('invalid_json', $body['error']['code']);
        $this->assertEquals('Invalid JSON provided', $body['error']['detail']);
    }
    public function test_if_creates_a_product_with_stringed_price(): void
    {
        $client = static::createClient();

        $product = (new ProductBuilder())->build();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => $product->id()->value, 'name' => $product->name()->value, 'price' => '10.98'])
        );

        $this->assertResponseStatusCodeSame(201);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals(10.98, $body['data']['price']);
    }

    public function test_it_returns_400_on_non_numeric_price(): void
    {
        $client = static::createClient();

        $product = (new ProductBuilder())->build();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => $product->id()->value, 'name' => $product->name()->value, 'price' => 'abc'])
        );

        $this->assertResponseStatusCodeSame(400);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('validation_failed', $body['error']['code']);
        $this->assertEquals('price: must be numeric', $body['error']['detail']);
    }

    public function test_it_returns_400_on_unexpected_field(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => (string) new Ulid(), 'name' => 'Keyboard', 'price' => 29.99, 'discount' => 5])
        );

        $this->assertResponseStatusCodeSame(400);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('validation_failed', $body['error']['code']);
        $this->assertEquals('discount: This field was not expected', $body['error']['detail']);
    }

    public function test_it_returns_400_on_missing_id(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['name' => 'Keyboard', 'price' => 29.99])
        );

        $this->assertResponseStatusCodeSame(400);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('validation_failed', $body['error']['code']);
        $this->assertEquals('id: This field is required', $body['error']['detail']);
    }

    public function test_it_returns_400_on_malformed_id(): void
    {
        $client = static::createClient();

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => 'not-a-ulid', 'name' => 'Keyboard', 'price' => 29.99])
        );

        $this->assertResponseStatusCodeSame(400);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('validation_failed', $body['error']['code']);
        $this->assertEquals('Product id "not-a-ulid" is not a valid ULID', $body['error']['detail']);
    }

    public function test_it_returns_409_when_the_id_is_already_taken(): void
    {
        $client = static::createClient();
        $repository = static::getContainer()->get(ProductRepositoryInterface::class);
        $existing = (new ProductBuilder())->build();
        $repository->save($existing);

        $client->request(
            'POST',
            '/api/products',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode(['id' => $existing->id()->value, 'name' => 'Other', 'price' => 1.5])
        );

        $this->assertResponseStatusCodeSame(409);

        $body = json_decode($client->getResponse()->getContent(), true);

        $this->assertEquals('conflict', $body['error']['code']);
        $this->assertEquals(sprintf('Product "%s" already exists', $existing->id()->value), $body['error']['detail']);
    }
}
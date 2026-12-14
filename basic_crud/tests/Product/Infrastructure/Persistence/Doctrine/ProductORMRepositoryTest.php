<?php

declare(strict_types=1);

namespace Test\Product\Infrastructure\Persistence\Doctrine;

use App\Product\Domain\ValueObject\ProductId;
use App\Product\Infrastructure\Persistence\Doctrine\ProductORMRepository;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Uid\Ulid;
use Test\Product\Domain\ProductBuilder;

final class ProductORMRepositoryTest extends KernelTestCase
{
    private ProductORMRepository $subject;
    private Connection $db;

    protected function setUp(): void
    {
        self::bootKernel();
        $container = static::getContainer();

        $this->subject = new ProductORMRepository(
            $container->get(EntityManagerInterface::class)
        );
        $this->db = $container->get('doctrine')->getConnection();
        $this->db->executeStatement('TRUNCATE TABLE products RESTART IDENTITY CASCADE');
    }

    public function test_it_saves_a_product(): void
    {
        $product = (new ProductBuilder())->build();

        $this->subject->save($product);

        $row = $this->db->fetchAssociative(
            'SELECT * FROM products WHERE id = ?',
            [$product->id()->value]
        );

        $this->assertNotFalse($row);
        $this->assertSame($product->id()->value, $row['id']);
        $this->assertSame($product->name()->value, $row['name']);
        $this->assertSame($product->price()->value, (float) $row['price']);
    }

    public function test_it_finds_a_product_by_id(): void
    {
        $product = (new ProductBuilder())->withName('Keyboard')->withPrice(49.99)->build();
        $this->subject->save($product);

        $found = $this->subject->find($product->id());

        $this->assertNotNull($found);
        $this->assertSame($product->id()->value, $found->id()->value);
        $this->assertEquals($product->name(), $found->name());
        $this->assertEquals($product->price(), $found->price());
    }

    public function test_it_returns_null_when_product_not_found(): void
    {
        $id = new Ulid();
        $found = $this->subject->find(ProductId::fromStorage((string) $id));

        $this->assertNull($found);
    }

    public function test_it_returns_all_products(): void
    {
        $products = [
            (new ProductBuilder())->build(),
            (new ProductBuilder())->build(),
        ];
        foreach ($products as $product) {
            $this->subject->save($product);
        }
        $found = $this->subject->findAll();
        $this->assertCount(2, $found);
    }

    public function test_it_deletes_a_product(): void
    {
        $product = (new ProductBuilder())->build();
        $this->subject->save($product);
        $this->subject->remove($product);
        $found = $this->subject->find($product->id());
        $this->assertNull($found);
    }

    public function test_it_finds_a_product_by_partial_name(): void
    {
        $product = (new ProductBuilder())->withName('Keyboard')->build();
        $this->subject->save($product);
        $found = $this->subject->findByPartialName('Key');
        $this->assertCount(1, $found);
        $this->assertSame($product->id()->value, $found[0]->id()->value);
    }

    public function test_it_finds_a_product_by_exact_name(): void
    {
        $product = (new ProductBuilder())->withName('Keyboard')->build();
        $this->subject->save($product);
        $found = $this->subject->findByName('Keyboard');
        $this->assertCount(1, $found);
        $this->assertSame($product->id()->value, $found[0]->id()->value);
    }

    public function test_find_by_name_does_not_match_partial_name(): void
    {
        $product = (new ProductBuilder())->withName('Keyboard')->build();
        $this->subject->save($product);
        $found = $this->subject->findByName('Key');
        $this->assertCount(0, $found);
    }
}
<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookItem;
use App\Models\Category;
use App\Models\PurchaseBatch;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $batch = PurchaseBatch::firstOrCreate(
                ['code' => 'SEEDER-INITIAL'],
                [
                    'purchased_at' => now()->toDateString(),
                    'supplier' => 'Seeder Perpustakaan',
                    'notes' => 'Batch awal data buku.',
                ]
            );

            $categoryIds = Category::query()->pluck('id');

            if ($categoryIds->isEmpty()) {
                throw new \RuntimeException(
                    'Kategori buku belum tersedia. Jalankan CategorySeeder terlebih dahulu.'
                );
            }

            Book::factory()
                ->count(200)
                ->sequence(fn () => [
                    'category_id' => $categoryIds->random(),
                    'stock' => 0,
                ])
                ->create()
                ->each(function (Book $book) use ($batch): void {
                    $stock = random_int(11, 20);

                    $items = [];

                    for ($i = 1; $i <= $stock; $i++) {
                        $items[] = [
                            'book_id' => $book->id,
                            'purchase_batch_id' => $batch->id,
                            'barcode' => 'BK'.Str::upper((string) Str::ulid()),
                            'condition' => 'baik',
                            'status' => 'tersedia',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }

                    BookItem::insert($items);

                    // Sinkronkan total stok buku
                    $book->update([
                        'stock' => $stock,
                    ]);
                });
        });
    }
}

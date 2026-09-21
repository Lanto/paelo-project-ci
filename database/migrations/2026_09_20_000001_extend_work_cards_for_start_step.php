<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('work_cards', 'quart') && $this->isBooleanLike('quart')) {
            if (! Schema::hasColumn('work_cards', 'quart_tmp')) {
                Schema::table('work_cards', function (Blueprint $table) {
                    $table->string('quart_tmp')->nullable()->after('created_by');
                });
            }

            DB::table('work_cards')->orderBy('id')->chunkById(100, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('work_cards')->where('id', $row->id)->update([
                        'quart_tmp' => ((int) $row->quart) === 1 ? 'nuit' : 'jour',
                    ]);
                }
            });

            Schema::table('work_cards', function (Blueprint $table) {
                $table->dropColumn('quart');
            });

            Schema::table('work_cards', function (Blueprint $table) {
                $table->string('quart')->nullable()->after('created_by');
            });

            DB::table('work_cards')->orderBy('id')->chunkById(100, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('work_cards')->where('id', $row->id)->update([
                        'quart' => $row->quart_tmp,
                    ]);
                }
            });
        }

        if (Schema::hasColumn('work_cards', 'quart_tmp')) {
            if (Schema::hasColumn('work_cards', 'quart')) {
                DB::table('work_cards')
                    ->whereNull('quart')
                    ->whereNotNull('quart_tmp')
                    ->update([
                        'quart' => DB::raw('quart_tmp'),
                    ]);
            }

            Schema::table('work_cards', function (Blueprint $table) {
                $table->dropColumn('quart_tmp');
            });
        }

        Schema::table('work_cards', function (Blueprint $table) {
            if (! Schema::hasColumn('work_cards', 'date')) {
                $table->date('date')->nullable()->after('quart');
            }
            if (! Schema::hasColumn('work_cards', 'current_situation')) {
                $table->text('current_situation')->default('');
            }
            if (! Schema::hasColumn('work_cards', 'special_conditions')) {
                $table->text('special_conditions')->default('');
            }
            if (! Schema::hasColumn('work_cards', 'permit_id')) {
                $table->unsignedBigInteger('permit_id')->nullable();
            }
            if (! Schema::hasColumn('work_cards', 'vehicle_id')) {
                $table->unsignedBigInteger('vehicle_id')->nullable();
            }
            if (! Schema::hasColumn('work_cards', 'parking_id')) {
                $table->unsignedBigInteger('parking_id')->nullable();
            }
            if (! Schema::hasColumn('work_cards', 'usage_state')) {
                $table->string('usage_state')->nullable();
            }
            if (! Schema::hasColumn('work_cards', 'fitness_worker')) {
                $table->string('fitness_worker')->nullable();
            }
            if (! Schema::hasColumn('work_cards', 'fitness_supervisor')) {
                $table->string('fitness_supervisor')->nullable();
            }
        });

        $this->ensureStringFitnessColumn('fitness_worker');
        $this->ensureStringFitnessColumn('fitness_supervisor');

        $this->ensureForeignKey('work_cards_permit_id_foreign', 'permit_id', 'permits');
        $this->ensureForeignKey('work_cards_vehicle_id_foreign', 'vehicle_id', 'vehicles');
        $this->ensureForeignKey('work_cards_parking_id_foreign', 'parking_id', 'parkings');
    }

    public function down(): void
    {
        // Intentionally minimal: schema may pre-exist from earlier drafts.
    }

    private function isBooleanLike(string $column): bool
    {
        $columnInfo = collect(DB::select('SHOW COLUMNS FROM work_cards'))
            ->first(fn ($col) => $col->Field === $column);

        if ($columnInfo === null) {
            return false;
        }

        $type = strtolower((string) $columnInfo->Type);

        return str_contains($type, 'tinyint') || str_contains($type, 'bool');
    }

    private function ensureStringFitnessColumn(string $column): void
    {
        if (! Schema::hasColumn('work_cards', $column) || ! $this->isBooleanLike($column)) {
            return;
        }

        $tmp = $column.'_tmp';

        Schema::table('work_cards', function (Blueprint $table) use ($tmp) {
            $table->string($tmp)->nullable();
        });

        DB::table('work_cards')->orderBy('id')->chunkById(100, function ($rows) use ($column, $tmp): void {
            foreach ($rows as $row) {
                $value = $row->{$column};
                $mapped = null;
                if ($value === null) {
                    $mapped = null;
                } elseif ((int) $value === 1) {
                    $mapped = 'oui';
                } else {
                    $mapped = 'non';
                }

                DB::table('work_cards')->where('id', $row->id)->update([
                    $tmp => $mapped,
                ]);
            }
        });

        Schema::table('work_cards', function (Blueprint $table) use ($column) {
            $table->dropColumn($column);
        });

        Schema::table('work_cards', function (Blueprint $table) use ($column) {
            $table->string($column)->nullable();
        });

        DB::table('work_cards')->orderBy('id')->chunkById(100, function ($rows) use ($column, $tmp): void {
            foreach ($rows as $row) {
                DB::table('work_cards')->where('id', $row->id)->update([
                    $column => $row->{$tmp},
                ]);
            }
        });

        Schema::table('work_cards', function (Blueprint $table) use ($tmp) {
            $table->dropColumn($tmp);
        });
    }

    private function ensureForeignKey(string $name, string $column, string $references): void
    {
        $exists = collect(DB::select('
            SELECT CONSTRAINT_NAME
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND CONSTRAINT_NAME = ?
              AND CONSTRAINT_TYPE = ?
        ', ['work_cards', $name, 'FOREIGN KEY']))->isNotEmpty();

        if ($exists) {
            return;
        }

        Schema::table('work_cards', function (Blueprint $table) use ($column, $references) {
            $table->foreign($column)->references('id')->on($references)->nullOnDelete();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $t) { $t->id(); $t->string('name'); $t->string('contact')->nullable(); $t->text('notes')->nullable(); $t->timestamps(); });
        Schema::create('materials', function (Blueprint $t) { $t->id(); $t->string('sku')->unique(); $t->string('name'); $t->string('hazard_class')->default('General'); $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete(); $t->decimal('stock',12,2)->default(0); $t->decimal('reserved',12,2)->default(0); $t->decimal('reorder_level',12,2)->default(10); $t->string('unit')->default('L'); $t->timestamps(); });
        Schema::create('material_requests', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->constrained(); $t->foreignId('material_id')->constrained(); $t->decimal('quantity',12,2); $t->string('status')->default('pending'); $t->text('purpose'); $t->foreignId('approved_by')->nullable()->constrained('users'); $t->timestamps(); });
        Schema::create('movements', function (Blueprint $t) { $t->id(); $t->foreignId('material_id')->constrained(); $t->foreignId('user_id')->constrained(); $t->string('type'); $t->decimal('quantity',12,2); $t->string('reference')->nullable(); $t->timestamps(); });
        Schema::create('documents', function (Blueprint $t) { $t->id(); $t->foreignId('material_id')->constrained()->cascadeOnDelete(); $t->string('name'); $t->string('path'); $t->foreignId('user_id')->constrained(); $t->timestamps(); });
        Schema::create('audit_logs', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('event'); $t->string('ip')->nullable(); $t->json('details')->nullable(); $t->timestamps(); });
    }
    public function down(): void { foreach (['audit_logs','documents','movements','material_requests','materials','suppliers'] as $table) Schema::dropIfExists($table); }
};

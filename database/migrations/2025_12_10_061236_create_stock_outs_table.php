<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up()
{
Schema::create('stock_outs', function (Blueprint $table) {
$table->id();
$table->foreignId('item_id')->constrained()->cascadeOnDelete();
$table->foreignId('user_id')->constrained()->cascadeOnDelete();
$table->integer('qty');
$table->string('requested_by')->nullable(); // nama karyawan yang minta
$table->text('note')->nullable();
$table->timestamps();
});
}


public function down()
{
Schema::dropIfExists('stock_outs');
}
};
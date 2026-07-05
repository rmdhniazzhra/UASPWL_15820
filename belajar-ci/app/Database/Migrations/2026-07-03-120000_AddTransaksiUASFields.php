<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTransaksiUASFields extends Migration
{
    public function up()
    {
        $fields = [
            'biaya_admin' => [
                'type'       => 'DOUBLE',
                'null'       => true,
            ],
            'kupon_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
            'diskon_kupon' => [
                'type'       => 'DOUBLE',
                'null'       => true,
            ],
            'cashback' => [
                'type'       => 'DOUBLE',
                'null'       => true,
            ],
        ];
        $this->forge->addColumn('transaction', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', ['biaya_admin', 'kupon_code', 'diskon_kupon', 'cashback']);
    }
}

<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_045254_create_order_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%order}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer(),
            'lead_id' => $this->integer(),
            'status' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'deleted_at' => $this->integer(),
        ], $this->tableOptions());

        $this->createIndex('idx-order-client_id', '{{%order}}', 'client_id');
        $this->createIndex('idx-order-lead_id', '{{%order}}', 'lead_id', true);
        $this->createIndex('idx-order-status', '{{%order}}', 'status');
        $this->addForeignKey('fk-order-client_id-client-id', '{{%order}}', 'client_id', '{{%client}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-order-lead_id-lead-id', '{{%order}}', 'lead_id', '{{%lead}}', 'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-order-lead_id-lead-id', '{{%order}}');
        $this->dropForeignKey('fk-order-client_id-client-id', '{{%order}}');
        $this->dropTable('{{%order}}');
    }

    private function tableOptions(): string|null
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB'
            : null;
    }
}

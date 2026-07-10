<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_045255_create_comment_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%comment}}', [
            'id' => $this->primaryKey(),
            'lead_id' => $this->integer(),
            'order_id' => $this->integer(),
            'text' => $this->text()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'deleted_at' => $this->integer(),
        ], $this->tableOptions());

        $this->createIndex('idx-comment-lead_id', '{{%comment}}', 'lead_id');
        $this->createIndex('idx-comment-order_id', '{{%comment}}', 'order_id');
        $this->addForeignKey('fk-comment-lead_id-lead-id', '{{%comment}}', 'lead_id', '{{%lead}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('fk-comment-order_id-order-id', '{{%comment}}', 'order_id', '{{%order}}', 'id', 'SET NULL', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-comment-order_id-order-id', '{{%comment}}');
        $this->dropForeignKey('fk-comment-lead_id-lead-id', '{{%comment}}');
        $this->dropTable('{{%comment}}');
    }

    private function tableOptions(): string|null
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB'
            : null;
    }
}

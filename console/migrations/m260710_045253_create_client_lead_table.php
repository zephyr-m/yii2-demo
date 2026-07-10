<?php

declare(strict_types=1);

use yii\db\Migration;

class m260710_045253_create_client_lead_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%client_lead}}', [
            'id' => $this->primaryKey(),
            'client_id' => $this->integer()->notNull(),
            'lead_id' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'deleted_at' => $this->integer(),
        ], $this->tableOptions());

        $this->createIndex('idx-client_lead-client_id', '{{%client_lead}}', 'client_id');
        $this->createIndex('idx-client_lead-lead_id', '{{%client_lead}}', 'lead_id');
        $this->createIndex('idx-client_lead-client_id-lead_id', '{{%client_lead}}', ['client_id', 'lead_id'], true);
        $this->addForeignKey('fk-client_lead-client_id-client-id', '{{%client_lead}}', 'client_id', '{{%client}}', 'id', 'RESTRICT', 'CASCADE');
        $this->addForeignKey('fk-client_lead-lead_id-lead-id', '{{%client_lead}}', 'lead_id', '{{%lead}}', 'id', 'RESTRICT', 'CASCADE');
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-client_lead-lead_id-lead-id', '{{%client_lead}}');
        $this->dropForeignKey('fk-client_lead-client_id-client-id', '{{%client_lead}}');
        $this->dropTable('{{%client_lead}}');
    }

    private function tableOptions(): string|null
    {
        return $this->db->driverName === 'mysql'
            ? 'CHARACTER SET utf8 COLLATE utf8_unicode_ci ENGINE=InnoDB'
            : null;
    }
}

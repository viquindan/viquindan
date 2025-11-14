<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m241114_000000_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'username' => $this->string(255)->notNull()->unique(),
            'email' => $this->string(255)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'auth_key' => $this->string(255),
            'access_token' => $this->string(255),
            'status' => $this->integer()->notNull()->defaultValue(10),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        // Create indexes
        $this->createIndex('idx_user_username', '{{%user}}', 'username');
        $this->createIndex('idx_user_email', '{{%user}}', 'email');
        $this->createIndex('idx_user_access_token', '{{%user}}', 'access_token');
        $this->createIndex('idx_user_status', '{{%user}}', 'status');

        // Insert demo user
        // Password: demo123
        $this->insert('{{%user}}', [
            'username' => 'demo',
            'email' => 'demo@cronoleo.com',
            'password_hash' => '$2y$13$EjVGvXbKwXJvBxKxTG8xJ.bS8.YvV4eU5Q6XxHcL7Hn8c3Ux5LjMK',
            'auth_key' => 'demo_auth_key_' . md5(uniqid()),
            'access_token' => 'demo_token_' . md5(uniqid()),
            'status' => 10,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}

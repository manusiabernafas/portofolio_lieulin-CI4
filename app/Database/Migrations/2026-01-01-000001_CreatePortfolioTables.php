<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePortfolioTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'         => ['type' => 'VARCHAR', 'constraint' => 190],
            'password_hash' => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'               => ['type' => 'VARCHAR', 'constraint' => 160],
            'title'              => ['type' => 'VARCHAR', 'constraint' => 190],
            'short_description'  => ['type' => 'TEXT', 'null' => true],
            'email'              => ['type' => 'VARCHAR', 'constraint' => 190, 'null' => true],
            'location'           => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'photo'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'resume_file'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'availability'       => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'hero_badge'         => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'starburst_text'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'circular_words'     => ['type' => 'TEXT', 'null' => true],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('profile');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'           => ['type' => 'VARCHAR', 'constraint' => 190],
            'content'         => ['type' => 'TEXT', 'null' => true],
            'biography'       => ['type' => 'LONGTEXT', 'null' => true],
            'education'       => ['type' => 'TEXT', 'null' => true],
            'career_summary'  => ['type' => 'TEXT', 'null' => true],
            'personal_statement' => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('about');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'position'      => ['type' => 'VARCHAR', 'constraint' => 190],
            'company'       => ['type' => 'VARCHAR', 'constraint' => 190],
            'location'      => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'start_date'    => ['type' => 'DATE', 'null' => true],
            'end_date'      => ['type' => 'DATE', 'null' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'company_logo'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'published'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('experiences');

        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'title'              => ['type' => 'VARCHAR', 'constraint' => 190],
            'slug'               => ['type' => 'VARCHAR', 'constraint' => 190],
            'short_description'  => ['type' => 'TEXT', 'null' => true],
            'full_description'   => ['type' => 'LONGTEXT', 'null' => true],
            'thumbnail'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'case_study_image'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'category'           => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'client'             => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'role'               => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'project_date'       => ['type' => 'DATE', 'null' => true],
            'technologies'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'challenge'          => ['type' => 'TEXT', 'null' => true],
            'process'            => ['type' => 'TEXT', 'null' => true],
            'solution'           => ['type' => 'TEXT', 'null' => true],
            'result'             => ['type' => 'TEXT', 'null' => true],
            'live_url'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'repository_url'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'featured'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'published'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'display_order'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
            'updated_at'         => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('projects');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'image'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('project_id');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_images');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'project_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'image'         => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('project_id');
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('project_case_studies');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'category'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'level'         => ['type' => 'TINYINT', 'constraint' => 2, 'default' => 4],
            'percentage'    => ['type' => 'TINYINT', 'constraint' => 3, 'default' => 80],
            'icon'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'published'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('skills');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'          => ['type' => 'VARCHAR', 'constraint' => 120],
            'category'      => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'logo'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'website'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'usage_level'   => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'published'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('software');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'platform'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'url'           => ['type' => 'VARCHAR', 'constraint' => 255],
            'icon'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'display_order' => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'published'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('social_links');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'setting_key'=> ['type' => 'VARCHAR', 'constraint' => 120],
            'setting_value' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('setting_key');
        $this->forge->createTable('settings');

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 160],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 190],
            'subject'    => ['type' => 'VARCHAR', 'constraint' => 190],
            'message'    => ['type' => 'TEXT'],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('contact_messages');
    }

    public function down()
    {
        $this->forge->dropTable('contact_messages', true);
        $this->forge->dropTable('settings', true);
        $this->forge->dropTable('social_links', true);
        $this->forge->dropTable('software', true);
        $this->forge->dropTable('skills', true);
        $this->forge->dropTable('project_case_studies', true);
        $this->forge->dropTable('project_images', true);
        $this->forge->dropTable('projects', true);
        $this->forge->dropTable('experiences', true);
        $this->forge->dropTable('about', true);
        $this->forge->dropTable('profile', true);
        $this->forge->dropTable('users', true);
    }
}

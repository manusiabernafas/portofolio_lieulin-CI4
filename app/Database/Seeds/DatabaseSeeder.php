<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'name'          => 'Site Admin',
            'email'         => 'admin@example.com',
            'password_hash' => password_hash('ChangeMe_Portfolio!2026', PASSWORD_DEFAULT),
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        $this->db->table('profile')->insert([
            'name'              => 'Nara Vale',
            'title'             => 'Product Designer & Digital Strategist',
            'short_description' => 'I am a curious product designer who builds useful, intuitive, and quietly playful digital experiences. I care about how people feel while they move through a product — not only how it looks.',
            'email'             => 'hello@naravale.studio',
            'location'          => 'Bandung, Indonesia',
            'availability'      => 'Open for selected collaborations',
            'hero_badge'        => 'Welcome',
            'starburst_text'    => "N_\nVA!",
            'circular_words'    => 'Creative · Digital · Design · Development · Strategy · Experience ·',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        $this->db->table('about')->insert([
            'title'              => 'About the studio',
            'content'            => 'I work at the intersection of product thinking, visual systems, and front-end craft. The work is editorial: calm grids, sharp type, and one loud accent when it earns its place.',
            'biography'          => "Nara Vale is an independent product designer based in Bandung. After years inside product teams, the practice now lives as a small studio focused on brand-led digital products.\n\nThe work spans research, interface systems, and the occasional burst of Y2K geometry — always in service of clarity.",
            'education'          => "B.Des Visual Communication — 2018\nProduct Strategy Certificate — 2022",
            'career_summary'     => 'Designed product surfaces for commerce, finance, and travel teams. Led design systems, research sprints, and launch narratives.',
            'personal_statement' => 'Make it useful first. Then make it memorable.',
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);

        $experiences = [
            ['Senior Product Designer', 'Northline Studio', 'Remote', '2024-01-01', null, 'Lead product and brand systems for early-stage teams. Own research through launch.', 1],
            ['Product Designer', 'Kite & Copper', 'Jakarta', '2022-03-01', '2023-12-01', 'Shipped commerce and loyalty experiences, including a design system used by four squads.', 2],
            ['Visual Designer', 'Paper Orbit', 'Bandung', '2019-06-01', '2022-02-01', 'Editorial websites, identity systems, and campaign microsites.', 3],
        ];
        foreach ($experiences as $row) {
            $this->db->table('experiences')->insert([
                'position' => $row[0], 'company' => $row[1], 'location' => $row[2],
                'start_date' => $row[3], 'end_date' => $row[4], 'description' => $row[5],
                'display_order' => $row[6], 'published' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $this->writeSvg('projects', 'thumb-lumen.svg', '#F4D35E', 'LUMEN');
        $this->writeSvg('projects', 'thumb-harbor.svg', '#C1121F', 'HARBOR');
        $this->writeSvg('projects', 'thumb-skyline.svg', '#E8EEF5', 'SKYLINE');
        $this->writeSvg('projects/gallery', 'gal-01.svg', '#DFFF00', '01');
        $this->writeSvg('projects/gallery', 'gal-02.svg', '#5B21FF', '02');

        $projects = [
            [
                'title' => 'Lumen Ritual',
                'slug' => 'lumen-ritual',
                'short_description' => 'A calmer shopping ritual for a skincare house — fewer choices, clearer paths, more confidence at checkout.',
                'full_description' => 'Lumen needed a storefront that felt like a counter, not a catalog. We rebuilt the routine builder, product discovery, and post-purchase care around one idea: the ritual should feel personal without becoming noisy.',
                'thumbnail' => 'thumb-lumen.svg',
                'category' => 'UX / Product Design / Branding',
                'client' => 'Lumen Skincare Co.',
                'role' => 'Lead Product Designer',
                'project_date' => '2025-08-01',
                'technologies' => 'Figma, Research, Design System',
                'challenge' => 'Shoppers were overwhelmed by SKUs and abandoned the routine builder before checkout.',
                'process' => 'Interviews, store walkthroughs, card sorts, then a modular routine canvas prototyped with real catalog data.',
                'solution' => 'A guided builder with three lanes — skin, climate, time of day — and a quieter product page that leads with ritual, not discounts.',
                'result' => 'Checkout completion rose and support tickets about “which product do I buy?” dropped after launch.',
                'live_url' => 'https://example.com/lumen',
                'repository_url' => '',
                'featured' => 1,
                'display_order' => 1,
            ],
            [
                'title' => 'Harbor Everyday',
                'slug' => 'harbor-everyday',
                'short_description' => 'A mobile banking surface that treats payday, bills, and leftover cash as one readable story.',
                'full_description' => 'Harbor wanted a money view people would actually open. We designed a surplus manager that explains cashflow without a spreadsheet aesthetic.',
                'thumbnail' => 'thumb-harbor.svg',
                'category' => 'UX / Product Design',
                'client' => 'Harbor Mutual',
                'role' => 'Product Designer',
                'project_date' => '2024-11-01',
                'technologies' => 'Figma, Prototyping, Accessibility',
                'challenge' => 'Members could not see leftover money until after bills hit — too late to plan.',
                'process' => 'Mapped payday cycles, tested calendar vs. envelope models, and wrote microcopy with the finance team.',
                'solution' => 'A surplus strip on home, with period filters and a calm red/blue language for in vs. out.',
                'result' => 'Weekly active use of the money tab increased among the pilot cohort.',
                'live_url' => 'https://example.com/harbor',
                'repository_url' => '',
                'featured' => 1,
                'display_order' => 2,
            ],
            [
                'title' => 'Skyline Book',
                'slug' => 'skyline-book',
                'short_description' => 'A flight booking refresh that keeps the romance of travel without hiding the fare.',
                'full_description' => 'Skyline Air needed a booking flow that felt like a poster and behaved like a tool. We redesigned search, fare families, and the confirmation moment.',
                'thumbnail' => 'thumb-skyline.svg',
                'category' => 'UX / UI / Branding',
                'client' => 'Skyline Air',
                'role' => 'Product & Visual Designer',
                'project_date' => '2024-04-01',
                'technologies' => 'Figma, Motion, Content Design',
                'challenge' => 'The old booking engine buried fees and felt generic.',
                'process' => 'Audit of 14 competitor flows, workshop with ops, and a visual language drawn from vintage timetables.',
                'solution' => 'Transparent fare cards, a map-like itinerary, and a confirmation that looks like a boarding pass.',
                'result' => 'Drop-off between search and passenger details decreased in usability tests.',
                'live_url' => 'https://example.com/skyline',
                'repository_url' => '',
                'featured' => 1,
                'display_order' => 3,
            ],
        ];

        foreach ($projects as $project) {
            $project['published']  = 1;
            $project['created_at'] = $now;
            $project['updated_at'] = $now;
            $this->db->table('projects')->insert($project);
            $id = (int) $this->db->insertID();

            $this->db->table('project_images')->insertBatch([
                ['project_id' => $id, 'image' => 'gal-01.svg', 'caption' => 'Product frames', 'display_order' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['project_id' => $id, 'image' => 'gal-02.svg', 'caption' => 'System tiles', 'display_order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ]);
        }

        $caseSource = 'C:\\Users\\MyPC PRO\\Downloads\\screencapture-gloriaha-work-glowtastic-routine-building-shopping-experience-2026-09-30-11_58_18.png';
        $caseDestDir = WRITEPATH . 'uploads/projects/case-study/';
        if (! is_dir($caseDestDir)) {
            mkdir($caseDestDir, 0755, true);
        }
        $caseName = 'lumen-ritual-case-study.png';
        if (is_file($caseSource)) {
            copy($caseSource, $caseDestDir . $caseName);
            $this->db->table('project_case_studies')->insert([
                'project_id' => 1,
                'image' => $caseName,
                'caption' => 'Lumen Ritual — full case study',
                'display_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $this->db->table('projects')->where('id', 1)->update(['case_study_image' => $caseName]);
        }

        $skills = [
            ['UX Design', 'Design', 5, 95],
            ['Visual Systems', 'Design', 5, 92],
            ['Prototyping', 'Design', 4, 86],
            ['HTML / CSS', 'Development', 4, 84],
            ['JavaScript', 'Development', 3, 70],
            ['PHP', 'Development', 3, 68],
            ['Product Strategy', 'Product', 5, 90],
            ['Research', 'Product', 4, 82],
            ['Figma', 'Tools', 5, 96],
            ['Facilitation', 'Soft Skills', 4, 80],
        ];
        $i = 1;
        foreach ($skills as $s) {
            $this->db->table('skills')->insert([
                'name' => $s[0], 'category' => $s[1], 'level' => $s[2], 'percentage' => $s[3],
                'display_order' => $i++, 'published' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $tools = [
            ['Figma', 'UI / UX Design', 'Primary interface and prototype tool.', 'https://figma.com', 'Daily'],
            ['FigJam', 'Workshops', 'Maps, critiques, and alignment sessions.', 'https://figma.com', 'Weekly'],
            ['VS Code', 'Development', 'Front-end and CMS work.', 'https://code.visualstudio.com', 'Daily'],
            ['Notion', 'Product', 'Specs, research notes, and launch checklists.', 'https://notion.so', 'Daily'],
        ];
        $i = 1;
        foreach ($tools as $t) {
            $logo = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $t[0])) . '.svg';
            $this->writeSvg('software', $logo, '#111111', strtoupper(substr($t[0], 0, 2)));
            $this->db->table('software')->insert([
                'name' => $t[0], 'category' => $t[1], 'description' => $t[2], 'logo' => $logo,
                'website' => $t[3], 'usage_level' => $t[4], 'display_order' => $i++,
                'published' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $social = [
            ['LinkedIn', 'https://www.linkedin.com', 'linkedin', 1],
            ['Instagram', 'https://www.instagram.com', 'instagram', 2],
            ['GitHub', 'https://github.com', 'github', 3],
            ['Email', 'mailto:hello@naravale.studio', 'mail', 4],
            ['WhatsApp', 'https://wa.me/6281234567890', 'message-circle', 5],
        ];
        foreach ($social as $s) {
            $this->db->table('social_links')->insert([
                'platform' => $s[0], 'url' => $s[1], 'icon' => $s[2],
                'display_order' => $s[3], 'published' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $settings = [
            'site_name' => 'Nara Vale',
            'meta_description' => 'Product designer Nara Vale — editorial digital products with a retro-modern edge.',
            'footer_note' => 'All Rights Reserved.',
            'contact_intro' => "Let's work together.",
        ];
        foreach ($settings as $k => $v) {
            $this->db->table('settings')->insert([
                'setting_key' => $k, 'setting_value' => $v, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    private function writeSvg(string $folder, string $filename, string $bg, string $label): void
    {
        $dir = WRITEPATH . 'uploads/' . $folder . '/';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="900" viewBox="0 0 1200 900">
  <rect width="1200" height="900" fill="{$bg}"/>
  <rect x="40" y="40" width="1120" height="820" fill="none" stroke="#111" stroke-width="3"/>
  <circle cx="980" cy="160" r="70" fill="#DFFF00" stroke="#111" stroke-width="3"/>
  <text x="80" y="780" font-family="Arial Black, sans-serif" font-size="72" fill="#111">{$label}</text>
</svg>
SVG;
        file_put_contents($dir . $filename, $svg);
    }
}

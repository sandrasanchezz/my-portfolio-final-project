<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // The public page displays the most recently saved project first.
        foreach ([
            [
                'Laundry Management System',
                'Figma',
                'A laundry management system that helps organize laundry services and manage customer records.',
                'https://www.figma.com/design/cyjGEY30luyprNiqScEcuu/Laundry-Management-System?node-id=0-1&m=dev',
                'laundrysystem.png',
            ],
            [
                'Pubmats for SITeS General Assembly',
                'Canva',
                'A collection of publication materials designed for the SITeS General Assembly.',
                'https://www.canva.com/design/DAHUhiAeHCA/yjUsCmWYBC1OyTms7bainA/edit',
                'generalassembly.png',
            ],
            [
                'PHISMETS Dashboard System',
                'Figma',
                'A dashboard system for PHISMETS, a school organization, for managing their members and events.',
                'https://www.figma.com/proto/tULz1Pm8eH85e4SxgMqUAY/PHISMETS-Prototype?node-id=98-96&starting-point-node-id=98%3A2&t=xdtsN9NXT9Kc89YR-1',
                'dashboardsystem.png',
            ],
        ] as [$title, $category, $description, $project_url, $image]) {
            Project::firstOrCreate(
                ['title' => $title],
                compact('category', 'description', 'project_url', 'image')
            );
        }
    }
}

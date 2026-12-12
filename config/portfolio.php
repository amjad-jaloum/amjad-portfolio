<?php

return [
    'meta' => [
        'title' => "Amjad's Portfolio",
        'description' => 'Portfolio of Amjad (Amgad) — TALL-Stack & Full-Stack Desktop Developer, UI/UX Designer, and Content Creator.',
        'brand_prefix' => '<Amgad',
        'brand_accent' => '/',
        'brand_suffix' => '>',
        'background_image' => 'Img/Pngtree.png',
    ],

    /*
    |--------------------------------------------------------------------------
    | Page Sections
    |--------------------------------------------------------------------------
    | Toggle, reorder, or register new sections here without touching the layout.
    | Each entry maps to a Blade view and optionally appears in the navigation.
    */
    'sections' => [
        'home' => [
            'enabled' => true,
            'id' => 'SecHome',
            'label' => 'Home',
            'drawer_label' => 'Home',
            'drawer_tip' => 'Go to homepage',
            'view' => 'sections.hero',
            'in_nav' => true,
            'in_drawer' => true,
            'icon' => 'home',
        ],
        'projects' => [
            'enabled' => true,
            'id' => 'SecProjects',
            'label' => 'Projects',
            'drawer_label' => 'Projects',
            'drawer_tip' => 'View projects',
            'view' => 'sections.projects',
            'in_nav' => true,
            'in_drawer' => true,
            'icon' => 'briefcase',
        ],
        'about' => [
            'enabled' => true,
            'id' => 'SecAbout',
            'label' => 'About',
            'drawer_label' => 'About',
            'drawer_tip' => 'Learn more about me',
            'view' => 'sections.about',
            'in_nav' => true,
            'in_drawer' => true,
            'icon' => 'user',
        ],
        'contact' => [
            'enabled' => true,
            'id' => 'SecContact',
            'label' => 'Contact',
            'drawer_label' => 'Contact me',
            'drawer_tip' => 'Get in touch',
            'view' => 'sections.contact',
            'in_nav' => true,
            'in_drawer' => true,
            'icon' => 'chat',
        ],
    ],

    'hero' => [
        'greeting' => 'Hello,',
        'name' => "I'm Amgad",
        'roles' => [
            'TALL-Stack',
            'Full-Stack Desktop Developer',
            'UI UX Designer',
            'Photoshop Designer',
            'Content Creator',
        ],
        'code_mockup' => [
            'enum_name' => 'CoreSkills',
            'skills' => [
                'Tailwind',
                'Alpine',
                'Laravel',
                'Livewire',
                'Filament',
                'CSharp',
                'ADO_NET',
                'MySQL',
                'Git',
                'GitHub',
            ],
        ],
    ],

    'projects' => [
        [
            'title' => 'Integrated Career & Social Platform',
            'subtitle' => 'Full-Stack Development (Team Project)',
            'description' => 'This project is a web platform that blends social media features with career guidance powered by generative AI, designed as a beta simulation similar to LinkedIn.',
            'thumbnail' => 'Img/Screenshots/screen (6).png',
            'thumbnail_alt' => 'Integrated Career & Social Platform preview',
            'github_url' => 'https://github.com/Friend750/jobhub.git',
            'surface_class' => 'bg-white/5',
            'screenshots' => [
                'Img/Screenshots/screen (5).png',
                'Img/Screenshots/screen (1).png',
                'Img/Screenshots/screen (2).png',
                'Img/Screenshots/screen (4).png',
            ],
        ],
        [
            'title' => 'CareerAI – AI Career Advisor',
            'subtitle' => 'Full-Stack Development (Hackathon Project)',
            'description' => 'A web platform using generative AI for career guidance. It checks and analyzes the resume of the user to give a report about the resume and makes a quick optional questions session to analyze soft and technical skills.',
            'thumbnail' => 'Img/Screenshots/screen (3).png',
            'thumbnail_alt' => 'CareerAI – AI Career Advisor preview',
            'github_url' => 'https://github.com/Hussein1423/CareerBoost.git',
            'surface_class' => 'bg-white/10',
            'screenshots' => [],
        ],
    ],

    'about' => [
        'heading' => 'About Me',
        'avatar' => 'Img/amjad.png',
        'avatar_alt' => 'Amjad profile image',
        'paragraphs' => [
            'I’m a motivated and detail-oriented Junior Programmer with a <span class="font-semibold text-info">Bachelor’s degree in Computer Science</span> and hands-on experience in full-stack web development using <span class="font-semibold">Tailwind, Alpine JS, Laravel, Livewire, and MySQL</span>.',
            'Skilled in object-oriented programming, algorithmic problem-solving, and database management. Strong foundation in software development principles and a commitment to continuous learning and professional growth.',
            'Seeking an opportunity to contribute to dynamic development teams and apply technical skills to real-world challenges.',
        ],
    ],

    'resumes' => [
        [
            'label' => 'Software Engineer',
            'drawer_label' => 'Software Engineer Resume',
            'path' => 'MyResumes/Amgad-Galaom-Software-Engineer.pdf',
            'available' => true,
        ],
        [
            'label' => 'Desktop (Available Soon)',
            'drawer_label' => 'Desktop Resume (Available Soon)',
            'path' => null,
            'available' => false,
        ],
        [
            'label' => 'UI/UX',
            'drawer_label' => 'UI/UX Resume',
            'path' => 'MyResumes/Amjad-Galaom-Graphics-UIUX-Designer.pdf',
            'available' => true,
        ],
    ],

    'socials' => [
        [
            'label' => 'Email',
            'url' => 'mailto:amjadjaloom.job@gmail.com',
            'icon_class' => 'fa-solid fa-square-envelope fa-2xl',
            'external' => false,
        ],
        [
            'label' => 'GitHub',
            'url' => 'https://github.com/amjad-jaloum',
            'icon_class' => 'fa-brands fa-square-github fa-2xl',
            'external' => true,
        ],
        [
            'label' => 'LinkedIn',
            'url' => 'https://linkedin.com/in/amjad-galaom-70079120b',
            'icon_class' => 'fa-brands fa-square-linkedin fa-2xl',
            'external' => true,
        ],
        [
            'label' => 'Instagram',
            'url' => 'https://www.instagram.com/7.amjad.7',
            'icon_class' => 'fa-brands fa-square-instagram fa-2xl',
            'external' => true,
        ],
    ],

    'themes' => [
        'default' => 'Default',
        'cupcake' => 'Cupcake',
        'bumblebee' => 'Bumblebee',
        'emerald' => 'Emerald',
        'corporate' => 'Corporate',
        'synthwave' => 'Synthwave',
        'retro' => 'Retro',
        'valentine' => 'Valentine',
        'halloween' => 'Halloween',
        'garden' => 'Garden',
        'forest' => 'Forest',
        'aqua' => 'Aqua',
        'lofi' => 'Lofi',
        'pastel' => 'Pastel',
        'fantasy' => 'Fantasy',
        'wireframe' => 'Wireframe',
        'black' => 'Black',
        'luxury' => 'Luxury',
        'dracula' => 'Dracula',
        'cmyk' => 'Cmyk',
        'autumn' => 'Autumn',
        'business' => 'Business',
        'acid' => 'Acid',
        'lemonade' => 'Lemonade',
        'night' => 'Night',
        'coffee' => 'Coffee',
        'winter' => 'Winter',
    ],
];

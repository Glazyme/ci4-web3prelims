<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        return view('home', [
            'pageTitle' => 'Home',
            'members'   => $this->members(),
        ]);
    }

    public function about(): string
    {
        return view('about', [
            'pageTitle' => 'About Our Team',
            'members'   => $this->members(),
        ]);
    }

    public function projects(): string
    {
        return view('projects', ['pageTitle' => 'Our Projects']);
    }

    public function contact()
    {
        $data = [
            'pageTitle' => 'Contact Us',
            'errors'    => [],
            'old'       => [],
            'sent'      => false,
        ];

        if (strtolower($this->request->getMethod()) !== 'post') {
            return view('contact', $data);
        }

        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'email'   => 'required|valid_email|max_length[254]',
            'subject' => 'required|min_length[3]|max_length[150]',
            'message' => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            $data['errors'] = $this->validator->getErrors();
            $data['old'] = $this->request->getPost([
                'name',
                'email',
                'subject',
                'message',
            ]);

            return view('contact', $data);
        }

        $data['sent'] = true;

        return view('contact', $data);
    }

    public function school(): string
    {
        return view('school', ['pageTitle' => 'Our School']);
    }

    public function developers(): string
    {
        $members = $this->members();
        $members[0]['contribution'] = 'Actively participates in group discussions, shares creative ideas, and helps develop solutions to project challenges. Contributes to planning, organizing tasks, and ensuring that team objectives are achieved through cooperation.';

        return view('developers', [
            'pageTitle' => 'Developer Info',
            'members'   => $members,
            'skillAreas' => [
                [
                    'icon'   => '</>',
                    'title'  => 'Front-end Development',
                    'members' => [
                        'Benjie Caaya' => 'Familiar with HTML, CSS, JavaScript, and creating responsive web page layouts.',
                        'Louise Illut' => 'Knowledgeable in HTML and CSS, page structuring, content organization, and basic JavaScript.',
                        'Mary Joy Ragas' => 'Familiar with HTML, CSS styling, webpage formatting, and improving user experience.',
                    ],
                ],
                [
                    'icon'   => '{ }',
                    'title'  => 'Back-end Development',
                    'members' => [
                        'Benjie Caaya' => 'Basic knowledge of PHP, server-side scripting, and handling website functionality.',
                        'Louise Illut' => 'Familiar with PHP fundamentals, form handling, and connecting front-end components to back-end functions.',
                        'Mary Joy Ragas' => 'Knowledge of basic PHP, system functionality, and user account management.',
                    ],
                ],
                [
                    'icon'   => 'DB',
                    'title'  => 'Database and Data Modeling',
                    'members' => [
                        'Benjie Caaya' => 'Familiar with MySQL, database creation, table relationships, and SQL queries.',
                        'Louise Illut' => 'Knowledge of database organization, MySQL fundamentals, data management, and basic ERD creation.',
                        'Mary Joy Ragas' => 'Familiar with database structures, data organization, and basic SQL operations.',
                    ],
                ],
                [
                    'icon'   => 'UI',
                    'title'  => 'Interface Design and Prototyping',
                    'members' => [
                        'Benjie Caaya' => 'Basic knowledge of UI layout planning, website design, and visual consistency.',
                        'Louise Illut' => 'Interested in creative design, visual organization, user-friendly layouts, and interface aesthetics.',
                        'Mary Joy Ragas' => 'Familiar with interface planning, color coordination, typography, and improving website presentation.',
                    ],
                ],
                [
                    'icon'   => 'QA',
                    'title'  => 'Testing and Quality Assurance',
                    'members' => [
                        'Benjie Caaya' => 'Basic website functionality testing and troubleshooting.',
                        'Louise Illut' => 'User interface checking, identifying errors, and documenting issues.',
                        'Mary Joy Ragas' => 'Testing website features and checking consistency across pages.',
                    ],
                ],
                [
                    'icon'   => 'DOC',
                    'title'  => 'Documentation and Project Management',
                    'members' => [
                        'Benjie Caaya' => 'Assisting with technical documentation and project development.',
                        'Louise Illut' => 'Preparing project documentation, organizing information, and monitoring project requirements.',
                        'Mary Joy Ragas' => 'Assisting with research, documentation, and organizing project deliverables.',
                    ],
                ],
            ],
        ]);
    }

    private function members(): array
    {
        return [
            [
                'name'         => 'Benjie Caaya',
                'designation'  => 'Developer 01',
                'avatar'       => 'B',
                'photo'        => 'image/benjie.jpg',
                'bio'          => 'A motivated and adaptable individual eager to learn, grow, and develop new skills in technology. He is committed to gaining new knowledge, improving his technical abilities, and taking on new challenges.',
                'skills'       => ['Works independently or collaboratively', 'Communication'],
                'interests'    => 'Technology, website development, troubleshooting, and innovation.',
                'contribution' => 'Actively participates in group discussions, shares creative ideas, and helps develop solutions to project challenges. Contributes to planning, organizing tasks, and ensuring that team objectives are achieved through cooperation.',
            ],
            [
                'name'         => 'Louise Illut',
                'designation'  => 'Developer 02',
                'avatar'       => 'L',
                'photo'        => 'image/louise.jpeg',
                'bio'          => 'A curious and creative individual who enjoys exploring new ideas, discovering different perspectives, and continuously learning. Louise is passionate about literature, music, language learning, anime, and adventures that offer new experiences and opportunities for personal growth.',
                'skills'       => [
                    'Research and information gathering',
                    'Reading comprehension',
                    'Creative thinking',
                    'Critical thinking',
                    'Communication',
                    'Adaptability and continuous learning',
                    'Attention to detail',
                    'Curiosity and problem-solving',
                ],
                'interests'    => 'Reading, music, learning languages, anime, exploring cultures, adventures, and discovering new things.',
                'contribution' => 'Contributes creative ideas, research, and insights to the team. Brings curiosity, open-mindedness, and a willingness to learn when approaching challenges. Supports collaboration through effective communication, sharing ideas, and helping develop thoughtful and organized solutions.',
            ],
            [
                'name'         => 'Mary Joy Ragas',
                'designation'  => 'Developer 03',
                'avatar'       => 'M',
                'photo'        => 'image/joy.jpg',
                'bio'          => 'An aspiring web developer and IT student with a strong foundation in database management and front-end design. Passionate about building functional, user-friendly applications and solving real-world problems through clean code.',
                'skills'       => ['HTML and CSS', 'SQL and database management'],
                'interests'    => 'Web design, database architecture, and user interface (UI) development.',
                'contribution' => 'Assisted in designing the website layout and managing the back-end database structure to ensure smooth data handling and a responsive user experience.',
            ],
        ];
    }
}
'use strict';

const projects = [
    {
        title: 'Student Information Management System',
        description: 'A student-records system concept for organizing profiles, enrollment details, and academic information in one place.',
        category: 'Database Management',
        technologies: ['PHP', 'MySQL', 'Bootstrap'],
        status: 'Completed',
        year: 2025,
        mark: 'SIS',
        previewTitle: 'Student Records',
        visual: 'visual-indigo',
    },
    {
        title: 'Online Ordering Management System',
        description: 'A web-based ordering workflow concept for browsing products, reviewing a cart, and tracking order progress.',
        category: 'Web Development',
        technologies: ['HTML', 'CSS', 'JavaScript', 'PHP'],
        status: 'Completed',
        year: 2025,
        mark: 'ORD',
        previewTitle: 'Order Overview',
        visual: 'visual-coral',
    },
    {
        title: 'Library Management System',
        description: 'A library system concept for cataloging books, managing borrowing records, and checking item availability.',
        category: 'System Development',
        technologies: ['PHP', 'MySQL', 'Bootstrap'],
        status: 'Ongoing',
        year: 2026,
        mark: 'LIB',
        previewTitle: 'Library Catalog',
        visual: 'visual-teal',
    },
    {
        title: 'Personal Portfolio Website',
        description: 'A responsive portfolio concept for presenting a developer profile, selected work, and contact information.',
        category: 'Web Development',
        technologies: ['HTML', 'CSS', 'JavaScript'],
        status: 'Completed',
        year: 2026,
        mark: 'WEB',
        previewTitle: 'Portfolio Profile',
        visual: 'visual-violet',
    },
    {
        title: 'Inventory Management System',
        description: 'An inventory dashboard concept for tracking products, stock levels, and item movement.',
        category: 'Database Management',
        technologies: ['PHP', 'MySQL', 'JavaScript'],
        status: 'Ongoing',
        year: 2026,
        mark: 'INV',
        previewTitle: 'Inventory Summary',
        visual: 'visual-amber',
    },
    {
        title: 'E-Learning Platform',
        description: 'A learning platform concept for organizing course materials, lesson progress, and classroom resources.',
        category: 'System Development',
        technologies: ['HTML', 'CSS', 'JavaScript', 'PHP'],
        status: 'Planned',
        year: 2026,
        mark: 'LEARN',
        previewTitle: 'Course Dashboard',
        visual: 'visual-blue',
    },
];

const projectFilters = document.getElementById('projectFilters');
const projectGrid = document.getElementById('projectGrid');
const projectResultCount = document.getElementById('projectResultCount');
const projectCount = document.getElementById('projectCount');

if (!projectFilters || !projectGrid || !projectResultCount || !projectCount) {
    throw new Error('The Projects page is missing a required project display element.');
}

function createProjectCard(project) {
    const card = document.createElement('article');
    card.className = 'project-card';

    const visual = document.createElement('div');
    visual.className = `project-visual ${project.visual}`;
    visual.setAttribute('aria-hidden', 'true');

    const visualMark = document.createElement('span');
    visualMark.className = 'project-visual-mark';
    visualMark.textContent = project.mark;
    visual.append(visualMark);

    const preview = document.createElement('div');
    preview.className = 'project-preview';

    const previewBar = document.createElement('div');
    previewBar.className = 'preview-bar';
    for (let index = 0; index < 3; index += 1) {
        previewBar.append(document.createElement('i'));
    }

    const previewLayout = document.createElement('div');
    previewLayout.className = 'preview-layout';
    const previewSidebar = document.createElement('div');
    previewSidebar.className = 'preview-sidebar';
    for (let index = 0; index < 4; index += 1) {
        previewSidebar.append(document.createElement('i'));
    }

    const previewMain = document.createElement('div');
    previewMain.className = 'preview-main';
    const previewTitle = document.createElement('span');
    previewTitle.className = 'preview-title';
    previewTitle.textContent = project.previewTitle;
    const previewStats = document.createElement('div');
    previewStats.className = 'preview-stats';
    for (let index = 0; index < 3; index += 1) {
        previewStats.append(document.createElement('i'));
    }
    const previewRows = document.createElement('div');
    previewRows.className = 'preview-rows';
    for (let index = 0; index < 3; index += 1) {
        previewRows.append(document.createElement('i'));
    }

    previewMain.append(previewTitle, previewStats, previewRows);
    previewLayout.append(previewSidebar, previewMain);
    preview.append(previewBar, previewLayout);
    visual.append(preview);

    const cardContent = document.createElement('div');
    cardContent.className = 'project-card-content';

    const meta = document.createElement('div');
    meta.className = 'project-card-meta';
    const category = document.createElement('span');
    category.className = 'project-category';
    category.textContent = project.category;
    const status = document.createElement('span');
    status.className = `project-status status-${project.status.toLowerCase()}`;
    status.textContent = project.status;
    meta.append(category, status);

    const title = document.createElement('h3');
    title.textContent = project.title;
    const description = document.createElement('p');
    description.className = 'project-description';
    description.textContent = project.description;

    const techList = document.createElement('ul');
    techList.className = 'project-tech-list';
    techList.setAttribute('aria-label', 'Technologies used');
    project.technologies.forEach((technology) => {
        const item = document.createElement('li');
        item.textContent = technology;
        techList.append(item);
    });

    const footer = document.createElement('div');
    footer.className = 'project-card-footer';
    const yearLabel = document.createElement('span');
    yearLabel.textContent = 'YEAR';
    const year = document.createElement('strong');
    year.textContent = String(project.year);
    footer.append(yearLabel, year);

    cardContent.append(meta, title, description, techList, footer);
    card.append(visual, cardContent);

    return card;
}

function renderProjects(category = 'All Projects') {
    const visibleProjects = category === 'All Projects'
        ? projects
        : projects.filter((project) => project.category === category);

    projectGrid.replaceChildren(...visibleProjects.map(createProjectCard));
    projectResultCount.textContent = `Showing ${visibleProjects.length} ${visibleProjects.length === 1 ? 'project' : 'projects'}`;
}

function renderFilters() {
    const categories = ['All Projects', ...new Set(projects.map((project) => project.category))];

    categories.forEach((category, index) => {
        const filter = document.createElement('button');
        filter.className = 'project-filter';
        filter.type = 'button';
        filter.textContent = category;
        filter.setAttribute('aria-pressed', index === 0 ? 'true' : 'false');

        filter.addEventListener('click', () => {
            projectFilters.querySelectorAll('.project-filter').forEach((button) => {
                button.setAttribute('aria-pressed', String(button === filter));
            });
            renderProjects(category);
        });

        projectFilters.append(filter);
    });
}

projectCount.textContent = String(projects.length).padStart(2, '0');
renderFilters();
renderProjects();

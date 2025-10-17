<?php

$siteContent = [

    // ✅ Hero Section
    'hero_title' => 'Hi, I’m Ana Narimanidze',
    'hero_subtitle' => 'Digital Product Tester',
    'hero_button' => 'Hire Me',


   // ✅ Head / Meta / SEO
    'head' => [
    'title' => 'My Portfolio',
    'favicon' => 'assets/icons/favicon.png',
    'css_files' => [
        'assets/css/style.css',
        'assets/css/responsive.css',
        'assets/css/fonts.css',
    ],
    'external_css' => [
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css'
    ],
 ],



    // ✅ Navigation Menu
    'site_logo' => 'MyPortfolio',
    'nav_menu' => [
    'Home' => '#hero',
    'Services' => '#services',
    'Portfolio' => '#portfolio',
    'Blog' => '#blog',
    'Contact' => '#contact',
    ],

    // ✅ Services Section
    'services_title' => 'My Services',
    'services_subtitle' => 'What I can do for you',
    'services_list' => [
        [
            'icon' => 'assets/icons/code.png',
            'title' => 'Digital product testing',
            'description' => 'Manual and functional testing, bug detection, UX/UI validation, and reporting to ensure product quality and performance.'
        ],
        [
            'icon' => 'assets/icons/design.png',
            'title' => 'Wordpress development',
            'description' => 'Custom WordPress websites, theme setup and styling, plugin integration, and page building tailored to your needs.'
        ],
        [
            'icon' => 'assets/icons/seo.png',
            'title' => 'SEO Optimization',
            'description' => 'On-page SEO, keyword research, meta tags, and performance improvements to boost search visibility and rankings.'
        ],
    ],

    // ✅ Pricing Section
    'pricing_title' => 'Pricing Plans',
    'pricing_subtitle' => 'Choose the plan that fits you best',
    'pricing_plans' => [
        [
            'name' => 'Basic',
            'price' => '$199',
            'features' => ['1 Page Website', 'Basic SEO', 'Email Support'],
            'button_text' => 'Select Plan',
            'button_link' => '#',
            'featured' => false
        ],
        [
            'name' => 'Standard',
            'price' => '$399',
            'features' => ['5 Pages Website', 'Advanced SEO', 'Support & Updates'],
            'button_text' => 'Select Plan',
            'button_link' => '#',
            'featured' => true
        ],
        [
            'name' => 'Premium',
            'price' => '$799',
            'features' => ['10+ Pages', 'SEO + Marketing', '24/7 Support'],
            'button_text' => 'Select Plan',
            'button_link' => '#',
            'featured' => false
        ],
    ],

    // ✅ Testimonials Section
    'testimonials_title' => 'What Clients Say',
    'testimonials_subtitle' => 'Feedback from people I’ve worked with',
    'testimonials_list' => [
        [
            'name' => 'Alice Smith',
            'position' => 'Project Manager',
            'image' => 'assets/images/client1.jpg',
            'feedback' => 'Amazing work! Highly recommended!',
            'rating' => 5
        ],
        [
            'name' => 'Bob Johnson',
            'position' => 'CEO at CreativeHub',
            'image' => 'assets/images/client2.jpg',
            'feedback' => 'Delivered everything on time and with great quality.',
            'rating' => 4
        ],
        [
            'name' => 'Charlie Brown',
            'position' => 'Product Owner',
            'image' => 'assets/images/client3.jpg',
            'feedback' => 'Very professional and reliable!',
            'rating' => 5
        ],
    ],

    // ✅ Education Section
    'education_title' => 'Education',
    'education_subtitle' => 'My academic background',
    'education_list' => [
        [
            'degree' => 'Digital Product Tester',
            'institution' => 'Skillwill academy',
            'years' => 'Nov 2025 - ',
            'certificate' => 'Certificate Of Web Training',
            'description' => '“Learning digital product testing, including manual and functional testing, bug detection, UX/UI validation, and reporting to ensure product quality and performance.”'
        ],
        [
            'degree' => 'Programming From Zero',
            'institution' => 'Skillwill academy',
            'years' => 'Mar 2025 - Oct 2025',
            'certificate' => 'Certificate Of Programming From Zero',
            'description' => '“Learning programming from zero, developing foundational skills in coding, problem-solving, and basic concepts such as variables, conditions, and loops.”'
        ],
        [
            'degree' => 'The degree of bachelor of business administration in tourism management',
            'institution' => 'Ilia state University',
            'years' => 'OCt 2012 - Juni 2016',
            'certificate' => 'Certificate Of Tourism Management',
            'description' => 'Studied various aspects of tourism, including hospitality management, travel planning, and sustainable tourism practices. Gained skills in customer service, marketing, and event management.'
        ],
    ],

    // ✅ Work History Section
    'work_title' => 'Work Experience',
    'work_subtitle' => 'My professional background',
    'work_list' => [
        [
            'position' => 'Manual Software Testing Learner',
            'company' => 'Skillwill Academy',
            'years' => '2025 - Present',
            'description' => 'Engaged in comprehensive training on manual software testing methodologies, tools, and best practices to ensure high-quality software delivery.'
        ],
        [
            'position' => 'Junior Programming Trainee',
            'company' => 'Self-Directed Learning / Entry-Level Experience',
            'years' => '2025 - Present',
            'description' => 'Engaging in self-directed learning and entry-level projects to build foundational programming skills, including HTML, CSS, JavaScript, and PHP.'
        ],
        [
            'position' => 'WordPress & Web Basics Assistant',
            'company' => 'Freelance / Practice Projects',
            'years' => '2025 - Present',
            'description' => 'Assisting with WordPress setups, theme customization, and basic web development tasks for various clients and personal projects.'
        ],
    ],

    // ✅ Portfolio Section
    'portfolio_list' => [
        [
            'title' => 'Project 1',
            'category' => 'Sctatch',
            'image' => 'assets/images/project1.jpg',
            'url' => 'https://scratch.mit.edu/projects/1154691186',
        ],
        [
            'title' => 'Project 2',
            'category' => 'Lux_Ventus',
            'image' => 'assets/images/project2.jpg',
            'url' => 'https://github.com/MariamiTut/Lux_Ventus.git',
        ],
        [
            'title' => 'Project 3',
            'category' => 'WordPress',
            'image' => 'assets/images/project3.jpg',
            'url' => 'https://github.com/SalomeSivsivadze12345678/Online-Course.git',
        ],
        [
            'title' => 'Project 4',
            'category' => 'Logo',
            'image' => 'assets/images/project4.jpg',
            'url' => 'https://example.com/project4',
        ],
        [
            'title' => 'Project 5',
            'category' => 'UI',
            'image' => 'assets/images/project5.jpg',
            'url' => 'https://example.com/project5',
        ],
        [
            'title' => 'Project 6',
            'category' => 'Templates',
            'image' => 'assets/images/project6.jpg',
            'url' => 'https://example.com/project6',
        ],
        [
            'title' => 'Project 7',
            'category' => 'Branding',
            'image' => 'assets/images/project7.jpg',
            'url' => 'https://example.com/project7',
        ],
        [
            'title' => 'Project 8',
            'category' => 'Logo',
            'image' => 'assets/images/project8.jpg',
            'url' => 'https://example.com/project8',
        ],
        [
            'title' => 'Project 9',
            'category' => 'UI',
            'image' => 'assets/images/project9.jpg',
            'url' => 'https://example.com/project9',
        ],
    ],

    // ✅ Blog Section
    'blog_title' => 'Latest Blog Posts',
    'blog_subtitle' => 'Insights & articles I’ve written',
    'blog_list' => [
    [
        'title' => 'Digital Product Testing',
        'excerpt' => 'Usability Testing in Digital Product Development — A Practical Guide...',
        'full_text' => 'When I first started working with digital product testing, I didn’t realize how much of it depends on mindset rather than just tools. At the beginning, I used to think testing was only about clicking buttons and reporting bugs, but once I got involved in real projects, I saw how much responsibility there actually is. The smallest issue you catch early can save the whole team weeks of stress and rework.\n
                        One thing I’ve learned is that usability testing is just as important as functionality testing. Sometimes everything works technically, but users still struggle to complete simple actions. I remember testing a WordPress-based app where the “Sign Up” button was technically fine, but no one could find it because of the layout. That experience taught me how important real user flow is.\n
                        Bug reporting has also become a habit for me. Instead of just saying “This doesn’t work,” I try to describe what I did, what I expected, and what actually happened. Clear reporting makes developers take you seriously and helps them fix things faster.\n
                        I’m still improving every day, whether it’s learning new testing techniques or exploring tools like Jira, Trello, or Notion for bug tracking. The more I test, the more I realize that patience, attention to detail, and curiosity are the best skills you can have in this field.',
        'image' => 'assets/images/blog1.jpg',
        'link' => '#'
    ],
    [
        'title' => 'Top 10 WordPress Plugins for 2025',
        'excerpt' => 'Discover the must-have WordPress plugins to enhance your website\'s functionality and performance in 2024...',
        'full_text' => 'When I first started working with WordPress, I didn’t understand how big of a difference plugins can make. At some point, I used to download everything that looked useful, until my site became slow and messy. Over time, I learned to stick with plugins that are lightweight, well-supported, and actually needed.\n
                        One of my favorites is Yoast SEO. It’s been a game-changer for optimizing content and improving search rankings. The way it guides you through keyword usage and readability is super helpful, especially for beginners like me.\n
                        Another plugin I can’t live without is WPForms. Creating contact forms used to be a hassle, but WPForms makes it so easy with its drag-and-drop builder. Plus, it integrates well with email marketing services, which is a bonus.\n
                        For performance, I recommend using W3 Total Cache. Speed is crucial for user experience and SEO, and this plugin helps with caching and minifying files effectively.\n
                        Lastly, I’ve found that keeping plugins updated and removing unused ones is essential for security and performance. A cluttered site can lead to vulnerabilities, so regular maintenance is key.\n
                        Overall, the right plugins can transform a basic WordPress site into a powerful platform. It’s all about choosing wisely and focusing on quality over quantity.',
        'image' => 'assets/images/blog2.jpg',
        'link' => '#'
    ],
    [
        'title' => 'SEO Best Practices for Beginners',
        'excerpt' => 'Learn the essential SEO strategies to boost your website\'s visibility and ranking on search engines...',
        'full_text' => 'SEO used to sound very technical and overwhelming to me at first. I thought it was only for marketers or advanced developers. But once I started working on my own projects, I realized that most SEO improvements come from small, consistent actions—not complicated tricks.\n
                        For example, I once launched a WordPress website and completely ignored meta tags, image sizes, and internal linking. A few weeks later, I checked the performance and saw how bad it was. That’s when I started learning step by step: writing proper titles, adding alt text to images, and fixing broken links.\n
                        One of the most important lessons I learned is that content is king. No matter how well you optimize your site technically, if the content isn’t valuable or relevant, visitors won’t stay. I started focusing on creating useful blog posts and clear service pages that answer real questions.\n
                        Another key aspect is mobile optimization. With more people browsing on their phones, having a responsive design is crucial. I tested my sites on different devices to ensure they look good and function well everywhere.\n
                        Lastly, I found that patience is vital in SEO. Results don’t happen overnight. It took me months of consistent effort to see improvements in rankings and traffic. But with dedication and the right strategies, anyone can improve their site’s SEO effectively.',
        'image' => 'assets/images/blog3.jpg',
        'link' => '#'
    ], 
],

    // ✅ Contact Section
    'contact_title' => 'Get In Touch',
    'contact_subtitle' => 'Feel free to reach out anytime',
    'contact_button' => 'Send Message',
    'contact_email' => 'ananarimanidze57@gmail.com',
    'contact_phone' => '+123 456 789',
    'contact_location' => 'Your City, Country',

    // ✅ Map Section
    'map_title' => 'Available for Freelance in Georgia',
    'map_subtitle' => 'Based in Tbilisi',
    'map_iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11046918.366787832!2d32.03955720281201!3d41.77558817072543!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40440cd2fd36c1bf%3A0xefe0e0690f9b867!2sGeorgia!5e0!3m2!1sen!2sge!4v1700000000000',


    // ✅ Sidebar
    'sidebar' => [
        'image' => 'assets/images/ana.png',
        'name' => 'Ana Narimanidze',
        'role' => 'Digital product tester',

        'social_links' => [
            ['icon' => 'assets/icons/facebook.svg', 'url' => 'https://www.facebook.com/ana.narimanidze.9/'],
            ['icon' => 'assets/icons/linkedin.svg', 'url' => 'https://www.linkedin.com/in/ana-narimanidze-a61b2235a'],
            ['icon' => 'assets/icons/github.svg', 'url' => 'https://github.com/Ana-Narimanidze?tab=repositories'],
            ['icon' => 'assets/icons/instagram.svg', 'url' => 'https://www.instagram.com/?utm_source=pwa_homescreen&__pwa=1'],
        ],

        'personal_info' => [
            'Age' => 32,
            'Residence' => 'GE',
            'Freelance' => 'Available',
            'Address' => 'Tbilisi, Georgia'
        ],

        'languages' => [
            ['label' => 'Georgian', 'percent' => 100],
            ['label' => 'English', 'percent' => 60],
            ['label' => 'German', 'percent' => 90],
        ],

        'skills' => [
            ['label' => 'HTML', 'percent' => 90],
            ['label' => 'CSS', 'percent' => 85],
            ['label' => 'JS', 'percent' => 40],
            ['label' => 'PHP', 'percent' => 75],
            ['label' => 'WordPress', 'percent' => 85],
        ],

        'extra_skills' => [
            'Attention to Detail',
            'Bug Reporting',
            'Time Management',
            'Analytical Thinking',
            'Problem Solving',
            'Team Collaboration',
            'Communication Skills',
            'Documentation Skills'
        ],

        'cv_file' => 'assets/files/CV.pdf'
    ],


    // ✅ Footer Section
    'footer_copy' => 'My Portfolio. All Rights Reserved.',
    'footer_email' => 'ananarimanidze57@gmail.com',
    'footer_phone' => '+995 555 35 15 41',

    'footer_socials' => [
    'LinkedIn' => 'www.linkedin.com/in/ana-narimanidze-a61b2235a',
    'Facebook' => 'https://www.facebook.com/ana.narimanidze.9/',
    'GitHub' => 'https://github.com/Ana-Narimanidze?tab=repositories',
    'Instagram' => 'https://www.instagram.com/?utm_source=pwa_homescreen&__pwa=1'
],

    // ✅ Thank You Section ✅ (სწორ ადგილას!)
    'thankyou_section' => [
    'title'       => '✅ თქვენი შეტყობინება მიღებულია! | Your message has been received!',
    'subtitle'    => 'გმადლობთ რომ დამიკავშირდით. | Thank you for contacting me.',
    'button_text' => 'მთავარ გვერდზე დაბრუნება | Back to Home',
    'button_url'  => 'index.php'
 ],

];

?>
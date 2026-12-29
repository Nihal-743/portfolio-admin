<?php
// first-run content, same as the old static page.
// after this everything is edited from /admin

function seed_content($pdo)
{
    $settings = [
        'meta_title'       => 'Nihal Singh | Front-End Developer & Web Designer, New Delhi',
        'meta_description' => 'Nihal Singh - front-end developer and web designer in New Delhi. 1.8+ years of experience, 50+ live websites built with HTML, CSS, JavaScript, Tailwind CSS and Bootstrap.',

        'hero_badge'  => 'Open to full-time roles in Delhi NCR',
        'hero_hello'  => "Hi, I'm Nihal Singh.",
        'hero_title'  => 'Front-end developer who builds',
        'typed_words' => "responsive sites.\nclean, fast pages.\nlanding pages.\nonline stores.",
        'hero_lead'   => "Since April 2025 I've been designing and coding websites at a web agency in Delhi. 50+ of them are live today. I write clean, mobile-first HTML, CSS and JavaScript, and use Tailwind or Bootstrap when the project needs it.",
        'photo'       => 'img/nihal.jpg',
        'stat_sites'  => '50',
        'stat_years'  => '1.8',
        'float_stack' => '',
        'strip_items' => "HTML5\nCSS3\nJavaScript\nTailwind CSS\nBootstrap 5\nResponsive Design\nPage Speed\nOn-page SEO",

        'about_title' => 'I write the code that clients *actually* see.',
        'about_text'  => "I joined WebKey India as an intern in April 2025 and got a full-time front-end role six months later. Since then I've worked on online stores, travel booking sites, clinics, finance blogs and service businesses. Some I built from a blank file, others were WordPress themes I reshaped to fit the brand.\n\nI handle the whole front-end side: layouts, responsive behaviour, forms, cross-browser testing and finally putting the site live on cPanel or Hostinger. Alongside work I'm doing my MCA from IGNOU.",
        'stat3_num'   => 'All',
        'stat3_text'  => 'Industries: retail, travel, health, finance and more',
        'stat4_num'   => 'MCA',
        'stat4_text'  => 'Pursuing, IGNOU',

        'fact_looking'  => 'Front-End Developer / UI Developer role',
        'fact_type'     => 'Full-time',
        'fact_based'    => 'Najafgarh, New Delhi',
        'fact_location' => 'Delhi, Noida, Gurugram',

        'work_sub'  => 'Real client projects, all live right now. Cards marked "Built from scratch" I designed and coded myself, without a theme.',
        'work_more' => "That's 21 out of 50+. Happy to show you the rest on a call.",
        'exp_sub'   => '1.8+ years building websites at an agency (since April 2025). Before that, two years in logistics with Blue Dart.',
        'skills_sub' => "Front-end is what I do every day. Things marked (Basic) I can work with and fix, but I'm still learning them.",

        'contact_title' => "Hiring a front-end developer? *Let's talk.*",
        'contact_lead'  => "I'm looking for a full-time front-end developer or web designer role in Delhi, Noida or Gurugram. I usually reply the same day, by call, WhatsApp or email.",
        'email'     => 'nihalpanchal8002@gmail.com',
        'phone'     => '+91 88821 11743',
        'whatsapp'  => '918882111743',
        'location'  => 'Najafgarh, New Delhi',
        'github'    => 'https://github.com/Nihal-743',
        'linkedin'  => 'https://www.linkedin.com/in/nihal-singh-519897305/',
    ];

    $st = $pdo->prepare('INSERT INTO settings (key, value) VALUES (?, ?)');
    foreach ($settings as $k => $v) {
        $st->execute([$k, $v]);
    }

    // no default login on purpose - the first visit to /admin asks you to create one

    $projects = [
        ['2by2mart', 'https://2by2mart.com', 'shop', 'E-commerce', 1, 'img/work/2by2mart.jpg', 'Multi-vendor e-commerce marketplace. Front-end UI and responsive store pages.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js'],
        ['Jupiter Travels', 'https://jupitertravels.co', 'travel', 'Tour & travel', 1, 'img/work/jupitertravels.jpg', 'Travel website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css'],
        ['SirBus', 'https://sirbus.com', 'travel', 'Tour & travel', 1, 'img/work/sirbus.jpg', 'Bus travel website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
        ['Be The Police', 'https://bethepolice.in', 'other', 'Services', 1, 'img/work/bethepolice.jpg', 'Cyber-crime awareness website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
        ['Agra Tour Bus', 'https://agratourbus.com', 'travel', 'Tour & travel', 0, 'img/work/agratourbus.jpg', 'Tour and bus booking website for Google Ads traffic, with enquiry forms.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Bootstrap Icons'],
        ['Chiniya Badam', 'https://chiniyabadam.com', 'shop', 'E-commerce', 0, 'img/work/chiniyabadam.jpg', 'E-commerce website front-end with responsive product pages.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, Owl Carousel, Bootstrap Icons'],
        ['Classic Leathers India', 'https://classicleathersindia.com', 'shop', 'E-commerce', 0, 'img/work/classicleathersindia.jpg', 'E-commerce website front-end with responsive product pages.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css, PhotoSwipe'],
        ['IWI Tours & Travels', 'https://iwitoursandtravels.com', 'travel', 'Tour & travel', 0, 'img/work/iwitoursandtravels.jpg', 'Travel website front-end with tour listings and responsive layout.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome'],
        ['Royal Rana Travels', 'https://royalranatravels.com', 'travel', 'Tour & travel', 0, 'img/work/royalranatravels.jpg', 'Travel website front-end with tour listings and responsive layout.', 'HTML, CSS, JavaScript, Tailwind CSS, Font Awesome, Swiper'],
        ['InstaSafar', 'https://instasafar.in', 'travel', 'Tour & travel', 0, 'img/work/instasafar.jpg', 'Travel website front-end with tour listings and responsive layout.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, Flatpickr, Select2, Bootstrap Icons'],
        ['Physio Devotion', 'https://physiodevotion.com', 'other', 'Healthcare', 0, 'img/work/physiodevotion.jpg', 'Healthcare website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, GSAP, Magnific Popup'],
        ['AHK Tips', 'https://ahktips.com', 'other', 'Finance', 0, 'img/work/ahktips.jpg', 'Finance information website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Swiper, AOS'],
        ['Madfrog', 'https://www.madfrog.in', 'shop', 'E-commerce', 0, 'img/work/madfrog.jpg', 'E-commerce website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css'],
        ['Bonjour India Travel', 'https://www.bonjourindiatravel.com', 'travel', 'Tour & travel', 1, 'img/work/bonjourindiatravel.jpg', 'Travel website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Swiper, Custom CSS'],
        ['Adwik Divinee', 'https://www.adwikdivinee.com', 'shop', 'E-commerce', 0, 'img/work/adwikdivinee.jpg', 'E-commerce website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css, PhotoSwipe'],
        ['The Digital Dubai', 'https://www.thedigitaldubai.com', 'other', 'Digital marketing', 1, 'img/work/thedigitaldubai.jpg', 'Digital marketing agency website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
        ['Digital A2Z', 'https://www.digitala2z.com', 'other', 'Digital marketing', 1, 'img/work/digitala2z.jpg', 'Digital marketing website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Tailwind CSS, Font Awesome'],
        ['Dial4CRM', 'https://dial4crm.com', 'other', 'CRM software', 1, 'img/work/dial4crm.jpg', 'CRM software website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
        ['True Travels Vacations', 'https://www.truetravelsvacation.com', 'travel', 'Tour & travel', 1, 'img/work/truetravelsvacation.jpg', 'Delhi travel agency site with tour packages, rentals and a quote form.', 'HTML, CSS, JavaScript, Tailwind CSS, Font Awesome, Swiper'],
        ['Delhi Tour Bus', 'https://www.delhitourbus.com', 'travel', 'Tour & travel', 0, 'img/work/delhitourbus.jpg', 'Delhi tour bus website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Owl Carousel, Slick, Magnific Popup'],
        ['Delhi Tour Package', 'https://www.delhitourpackage.com', 'travel', 'Tour & travel', 1, 'img/work/delhitourpackage.jpg', 'Delhi tour packages website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
    ];
    $st = $pdo->prepare('INSERT INTO projects (title, url, category, tag, scratch, image, description, stack, sort) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    foreach ($projects as $i => $p) {
        $p[] = ($i + 1) * 10;
        $st->execute($p);
    }

    $jobs = [
        ['Oct 2025 – Present', 'Web Designer / Front-end Developer', 'WebKey India, New Delhi',
         "Designed, built and deployed 50+ responsive client websites using HTML, CSS, JavaScript, Bootstrap, Tailwind, React and WordPress.\nBuilt custom UIs from scratch for 2by2mart, Jupiter Travels, SirBus and Be The Police.\nTake care of deployment end to end: domains, hosting, cPanel and Hostinger hPanel, plus maintenance after launch.\nTest on different browsers and phones, and keep the page structure clean for SEO.\nWork with the SEO, ads and content teams so projects go out on the client's deadline.", 1],
        ['Apr 2025 – Sep 2025', 'Web Designer (Intern)', 'WebKey India, New Delhi',
         "Worked on real client projects under a senior developer.\nCustomised WordPress and HTML themes (layouts, colours, typography, new pages) to match each brand.\nBuilt contact and enquiry forms with JavaScript validation.", 0],
        ['Oct 2022 – Nov 2024', 'Delivery Associate', 'Blue Dart Express Ltd., New Delhi',
         'Managed daily delivery schedules and high-value shipments. This job taught me to be on time, every time.', 0],
    ];
    $st = $pdo->prepare('INSERT INTO jobs (period, title, company, points, is_current, sort) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($jobs as $i => $j) {
        $j[] = ($i + 1) * 10;
        $st->execute($j);
    }

    // skill line format:  "Name *" = highlighted,  "Name (basic)" / "Name (intermediate)" = level tag
    $skills = [
        ['Front-end', 'Main stack', "HTML5 *\nCSS3 *\nJavaScript ES6+ (intermediate) *\nTailwind CSS *\nBootstrap 5 *\nFont Awesome\nResponsive design\nReact.js (basic)\njQuery (basic)"],
        ['CMS & back-end', '', "WordPress (basic)\nWooCommerce (basic)\nPHP (basic)\nMySQL (basic)"],
        ['Strengths', '', "Mobile-first layouts\nLanding pages\nE-commerce sites\nCross-browser fixes\nPage speed\nOn-page SEO"],
        ['Tools', '', "VS Code\nChrome DevTools\nGitHub Pages\ncPanel\nHostinger hPanel"],
        ['Soft skills', '', "Team collaboration\nClient communication\nTime management\nProblem solving\nEnglish & Hindi"],
    ];
    $st = $pdo->prepare('INSERT INTO skill_groups (name, label, items, sort) VALUES (?, ?, ?, ?)');
    foreach ($skills as $i => $s) {
        $s[] = ($i + 1) * 10;
        $st->execute($s);
    }

    $steps = [
        ['Understand the brief', 'Sit with the SEO, ads and content team to know who the site is for and what it has to do.'],
        ['Design & build', 'Mobile-first layout in HTML, CSS and JavaScript. Tailwind or Bootstrap if it speeds things up.'],
        ['Test everywhere', 'Chrome, Firefox, Safari, phones and tablets. Forms, speed and on-page SEO get checked too.'],
        ['Go live & maintain', 'Domain, hosting and deployment on cPanel or hPanel, then updates once the site is out.'],
    ];
    $st = $pdo->prepare('INSERT INTO steps (title, text, sort) VALUES (?, ?, ?)');
    foreach ($steps as $i => $s) {
        $s[] = ($i + 1) * 10;
        $st->execute($s);
    }

    $edu = [
        ['2023 - Present', 'Master of Computer Applications', 'IGNOU', 'Pursuing'],
        ['2020 - 2023', 'Bachelor of Computer Applications', 'MDU, Rohtak', ''],
        ['2023 - 2024', 'Certification in Web Development', 'ESS Institute', ''],
        ['2020 / 2018', 'Class XII & Class X', 'CBSE', ''],
    ];
    $st = $pdo->prepare('INSERT INTO education (period, title, place, pill, sort) VALUES (?, ?, ?, ?, ?)');
    foreach ($edu as $i => $e) {
        $e[] = ($i + 1) * 10;
        $st->execute($e);
    }
}

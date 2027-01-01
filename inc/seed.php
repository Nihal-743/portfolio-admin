<?php
// first-run content, same as the old static page.
// after this everything is edited from /admin

function seed_content($pdo)
{
    $settings = [
        'meta_title'       => 'Nihal Singh | Web Designer, UI Developer & Front-End Developer, New Delhi',
        'meta_description' => 'Nihal Singh - web designer, UI developer and front-end developer in New Delhi. 1 year 8 months of experience, 50+ live websites built with HTML, CSS, JavaScript, Tailwind CSS and Bootstrap.',

        'site_role'   => 'Web Designer · UI Developer',
        'hero_badge'  => 'Open to full-time roles in Delhi NCR',
        'hero_hello'  => "Hi, I'm Nihal Singh.",
        'hero_title'  => 'Web designer & front-end developer who builds',
        'typed_words' => "responsive sites.\nclean, fast pages.\nlanding pages.\nonline stores.",
        'hero_lead'   => "Since April 2025 I've been designing and coding websites at a web agency in Delhi. 50+ of them are live today. I write clean, mobile-first HTML, CSS and JavaScript, and use Tailwind or Bootstrap when the project needs it.",
        'photo'       => 'img/nihal.jpg',
        'stat_sites'  => '50',
        'stat_years'  => '1.5',
        'float_stack' => '',
        'strip_items' => "HTML5\nCSS3\nJavaScript\nTailwind CSS\nBootstrap 5\nResponsive Design\nPage Speed\nOn-page SEO",

        'about_title' => 'I write the code that clients *actually* see.',
        'about_text'  => "I joined WebKey India as an intern in April 2025 and got a full-time front-end role three months later. Since then I've worked on online stores, travel booking sites, clinics, finance blogs and service businesses. Some I built from a blank file, others were WordPress themes I reshaped to fit the brand.\n\nI handle the whole front-end side: layouts, responsive behaviour, forms, cross-browser testing and finally putting the site live on cPanel or Hostinger. Alongside work I'm doing my MCA from IGNOU.",
        'stat3_num'   => 'All',
        'stat3_text'  => 'Industries: retail, travel, health, finance and more',
        'stat4_num'   => 'MCA',
        'stat4_text'  => 'Pursuing, IGNOU',

        'fact_looking'  => 'Web Designer / UI Developer / Front-End Developer',
        'fact_type'     => 'Full-time',
        'fact_based'    => 'Najafgarh, New Delhi',
        'fact_location' => 'Delhi, Noida, Gurugram',

        'work_sub'  => 'Real client projects, all live right now. Cards marked "Built from scratch" I designed and coded myself, without a theme.',
        'work_more' => "That's 20 out of 50+. Happy to show you the rest on a call.",
        'exp_sub'   => '1 year 8 months building websites at an agency (since April 2025).',
        'skills_sub' => "Front-end is what I do every day. Things marked (Basic) I can work with and fix, but I'm still learning them.",

        'contact_title' => "Hiring a front-end developer? *Let's talk.*",
        'contact_lead'  => "I'm looking for a full-time web designer, UI developer or front-end developer role in Delhi, Noida or Gurugram. I usually reply the same day, by call, WhatsApp or email.",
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
        ['Bonjour India Travel', 'https://www.bonjourindiatravel.com', 'travel', 'Tour & travel', 1, 'img/work/bonjourindiatravel.jpg', 'French and English India-tour website. Custom UI with tour pages, a multi-step trip planner and enquiry forms.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Swiper, Custom CSS'],
        ['Madfrog', 'https://www.madfrog.in', 'shop', 'E-commerce', 0, 'img/work/madfrog.jpg', 'Clothing store for men, women and kids. Responsive storefront with mega menu, product sliders, wishlist and mini-cart layouts.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css'],
        ['Adwik Divinee', 'https://www.adwikdivinee.com', 'shop', 'E-commerce', 0, 'img/work/adwikdivinee.jpg', 'Crystal and Rudraksha store. Brand-themed UI with category and product pages, zoom gallery and mobile slide-in panels.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css, PhotoSwipe'],
        ['2by2mart', 'https://2by2mart.com', 'shop', 'E-commerce', 1, 'img/work/2by2mart.jpg', 'Multi-vendor e-commerce marketplace. Front-end UI and responsive store pages.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js'],
        ['Jupiter Travels', 'https://jupitertravels.co', 'travel', 'Tour & travel', 1, 'img/work/jupitertravels.jpg', 'Travel website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css'],
        ['SirBus', 'https://sirbus.com', 'travel', 'Tour & travel', 1, 'img/work/sirbus.jpg', 'Bus travel website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
        ['Be The Police', 'https://bethepolice.in', 'other', 'Services', 1, 'img/work/bethepolice.jpg', 'Cyber-crime awareness website with custom UI built from scratch.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Custom CSS'],
        ['Agra Tour Bus', 'https://agratourbus.com', 'travel', 'Tour & travel', 0, 'img/work/agratourbus.jpg', 'Tour and bus booking website for Google Ads traffic, with enquiry forms.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Bootstrap Icons'],
        ['Chiniya Badam', 'https://chiniyabadam.com', 'shop', 'E-commerce', 0, 'img/work/chiniyabadam.jpg', 'E-commerce website front-end with responsive product pages.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, Owl Carousel, Bootstrap Icons'],
        ['Classic Leathers India', 'https://classicleathersindia.com', 'shop', 'E-commerce', 0, 'img/work/classicleathersindia.jpg', 'E-commerce website front-end with responsive product pages.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, WOW.js, Animate.css, PhotoSwipe'],
        ['Royal Rana Travels', 'https://royalranatravels.com', 'travel', 'Tour & travel', 0, 'img/work/royalranatravels.jpg', 'Travel website front-end with tour listings and responsive layout.', 'HTML, CSS, JavaScript, Tailwind CSS, Font Awesome, Swiper'],
        ['InstaSafar', 'https://instasafar.in', 'travel', 'Tour & travel', 0, 'img/work/instasafar.jpg', 'Travel website front-end with tour listings and responsive layout.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, Swiper, Flatpickr, Select2, Bootstrap Icons'],
        ['Physio Devotion', 'https://physiodevotion.com', 'other', 'Healthcare', 0, 'img/work/physiodevotion.jpg', 'Healthcare website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, jQuery, GSAP, Magnific Popup'],
        ['AHK Tips', 'https://ahktips.com', 'other', 'Finance', 0, 'img/work/ahktips.jpg', 'Finance information website front-end, responsive across devices.', 'HTML, CSS, JavaScript, Bootstrap, Font Awesome, Swiper, AOS'],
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
        ['Jul 2025 – Present', 'Web Designer / Front-end Developer', 'WebKey India, New Delhi',
         "Designed and developed 50+ client websites with clean, responsive UI in HTML, CSS, JavaScript, Bootstrap and Tailwind.\nBuilt 10 custom, pixel-perfect UIs from scratch for e-commerce, travel and service clients, including 2by2mart, Jupiter Travels, SirBus and Be The Police.\nCreated landing pages for clients running Google Ads, working with the ads and SEO team on page speed, mobile layout and enquiry forms.\nDeployed sites on cPanel and Hostinger hPanel, and tested every layout on mobile and across browsers before handover.", 1],
        ['Apr 2025 – Jul 2025', 'Web Designer (Intern)', 'WebKey India, New Delhi',
         "Completed a 3-month internship and moved into a full-time role at the same agency.\nWorked on live client projects under a senior developer, customising WordPress and HTML themes (layouts, colours, fonts and new pages) to match client branding.\nAdded contact and enquiry forms with JavaScript validation and handled content updates.", 0],
    ];
    $st = $pdo->prepare('INSERT INTO jobs (period, title, company, points, is_current, sort) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($jobs as $i => $j) {
        $j[] = ($i + 1) * 10;
        $st->execute($j);
    }

    // skill line format:  "Name *" = highlighted,  "Name (basic)" / "Name (intermediate)" = level tag
    $skills = [
        ['Front-end', 'Main stack', "HTML5 *\nCSS3 *\nJavaScript ES6+ (intermediate) *\nTailwind CSS *\nBootstrap 5 *\njQuery\nSemantic HTML\nReact.js (basic)\nAPI Basics"],
        ['CMS & back-end', '', "WordPress\nWooCommerce (basic)\nPHP (basic)\nMySQL (basic)"],
        ['Strengths', '', "UI design\nResponsive web design\nPixel-perfect development\nMobile-first layouts\nLanding page design\nCross-browser testing\nPage speed\nOn-page SEO"],
        ['Tools', '', "Git\nGitHub\nVS Code\nChrome DevTools\nFigma (learning)\ncPanel\nHostinger hPanel"],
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
        ['2023 - Present', 'Master of Computer Applications (MCA)', 'IGNOU', 'Expected 2027'],
        ['2020 - 2023', 'Bachelor of Computer Applications (BCA)', 'MDU, Rohtak', ''],
        ['2023 - 2024', 'Certification in Web Development', 'ESS Institute', ''],
        ['2020 / 2018', 'Class XII & Class X', 'CBSE', ''],
    ];
    $st = $pdo->prepare('INSERT INTO education (period, title, place, pill, sort) VALUES (?, ?, ?, ?, ?)');
    foreach ($edu as $i => $e) {
        $e[] = ($i + 1) * 10;
        $st->execute($e);
    }
}

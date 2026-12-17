<?php
return [
    'view_all' => 'View All',

    // Response messages for API/form calls
    'response_messages' => [
        'error' => 'Something Went Wrong',
        'success' => 'Success',
        'create_success' => 'Created successfully ✅',
        'update_success' => 'Updated successfully ✅ ',
        'deleted_successflly' => 'Deleted successfully ✅ ',
        'contact_success' => 'We Will Contact You Soon ✅ ',
    ],

    // header
    'header' => [
        'about' => 'About',
        'advantages' => 'Advantages',
        'discounts' => 'Discounts',
        'faq' => 'FAQ',
        'contacts' => 'Contacts',
        'partner' => 'Become a partner',
        'arabic' => 'العربية',
        'english' => 'English',
        'getApp' => 'Get App',
        'products' => 'Products',
    ],


    'sec_cover_title' => 'Your Deal is a Winning One',
    'sec_cover_description' => 'Our purpose is to empower merchants to reach a wider audience and promote their various offers, while giving customers the chance to stay in the loop on the latest deals and make direct purchases for the best possible value.',
    'sec_cover_btn_download_app' => 'Get the App',

    // sec_app_works
    'sec_app_works' => [
        'title' => 'How the Zaheed App Works',
        'step_1' => [
            'title' => 'Reviewing Offers from Store Pages',
            'description' => 'Browse and review offers from various store pages to find the best deals available.',
        ],
        'step_2' => [
            'title' => 'Choosing Products from Different Stores',
            'description' => 'Select products and services from different stores and add them to your cart.',
        ],
        'step_3' => [
            'title' => 'Direct Purchase',
            'description' => 'Complete the purchase by proceeding to checkout and making a payment.',
        ],
        'step_4' => [
            'title' => 'Receiving the Order',
            'description' => 'Receive your order at your specified address within the estimated delivery time.',
        ],
    ],



    // advantages
    'advantages' => [
        'title' => 'What are our advantages?',
        'advantage_1' => [
            'title' => 'The merchant can manage offers of multiple branches individually.',
            'description' => 'The merchant can manage offers of multiple branches individually.'
        ],
        'advantage_2' => [
            'title' => 'Allows the customer to display offers from nearby stores.',
            'description' => 'Allows the customer to display offers from nearby stores.'
        ],
        'advantage_3' => [
            'title' => 'Allows the customer to periodically monitor offers on stores.',
            'description' => 'Allows the customer to periodically monitor offers on stores.'
        ],
        'advantage_4' => [
            'title' => 'Ensuring the best price for the customer.',
            'description' => 'Ensuring the best price for the customer.'
        ],
    ],


    // sec_product
    'sec_product' => [
        'title' => 'Top discounts for now',
        'view_all' => 'View All',
        'save' => 'Save',
    ],

    // products_page
    'products_page' => [
        'eyebrow' => 'Best deals, all in one place',
        'title' => 'Products',
        'subtitle' => 'Browse Zaheed products and handpicked partner offers, with the savings shown upfront on every deal.',
        'tabs' => [
            'all' => 'All',
            'own' => 'Zaheed products',
            'affiliate' => 'Partner offers',
        ],
        'search_placeholder' => 'Search products...',
        'sort_label' => 'Sort by',
        'sort' => [
            'featured' => 'Featured',
            'savings' => 'Biggest savings',
            'price_asc' => 'Price: low to high',
            'price_desc' => 'Price: high to low',
        ],
        'results' => '{0} No products|{1} 1 product|[2,*] :count products',
        'clear_filters' => 'Clear filters',
        'empty_title' => 'No products found',
        'empty_text' => 'Try a different search or check back soon for new deals.',
        'partner_offer' => 'Partner offer',
        'platforms' => [
            'amazon' => 'Amazon',
            'noon' => 'noon',
        ],
        'view_on' => 'View on :platform',
        'sold_on' => 'Sold on :platform. Opens in a new tab',
        'check_price' => 'Check the current price on :platform',
        'price_as_of' => 'Price as of :time.',
        'price_notice' => 'Price as of the time shown; the price on :platform at the time of purchase applies.',
        'cta_title' => 'Get every deal in the Zaheed app',
        'cta_text' => 'Buy our products, track your savings and get notified about new offers.',
        'cta_button' => 'Download the app',
    ],

    // offer_request (request an offer widget)
    'offer_request' => [
        'eyebrow' => 'Request an offer',
        'title' => "Can't find what you're looking for?",
        'subtitle' => "Tell us the product you want and we'll hunt down the best offer for you.",
        'steps' => [
            ['title' => 'Tell us what you want', 'text' => 'The product name, and any details or links to similar products.'],
            ['title' => 'We search for you', 'text' => 'Our team checks our stores and partners for the best price.'],
            ['title' => 'Get your offer', 'text' => 'We contact you with the offer by phone or email.'],
        ],
        'free_note' => 'Free and no obligation.',
        'hero_link' => "Can't find it? Request an offer",
        'empty_cta' => 'Request this product',
        'fields' => [
            'product_name' => 'Product name',
            'details' => 'Details & requirements',
            'links' => 'Links to similar products',
            'link' => 'Link',
            'name' => 'Your name',
            'phone' => 'Mobile number',
            'email' => 'Email',
        ],
        'placeholders' => [
            'product_name' => 'e.g. PlayStation Plus 12 months (Saudi account)',
            'details' => 'Brand, model, size, color, budget, quantity… anything that helps us find the right offer.',
            'link' => 'https://',
            'name' => 'Optional',
            'phone' => '05XXXXXXXX',
            'email' => 'name@example.com',
        ],
        'optional' => 'Optional',
        'links_hint' => 'Paste up to 3 links to the same or a similar product.',
        'add_link' => 'Add another link',
        'remove_link' => 'Remove link',
        'contact_title' => 'How can we reach you?',
        'contact_hint' => 'Mobile or email, at least one, so we can send you the offer.',
        'submit' => 'Send request',
        'sending' => 'Sending…',
        'privacy' => 'We only use your details to reply to this request.',
        'success_title' => 'Request received!',
        'success_text' => "Thanks! We're on it and will contact you with the best offer we find.",
        'success_again' => 'Request another product',
        'errors' => [
            'contact' => 'Please add your mobile number or email so we can send you the offer.',
            'phone' => 'Please enter a valid Saudi mobile number, e.g. 05XXXXXXXX.',
            'link' => 'Please enter a full link starting with http:// or https://',
            'too_many' => 'You have sent several requests. Please try again in a few minutes.',
            'generic' => 'Something went wrong. Please try again.',
        ],
    ],

    // download_page
    'download_page' => [
        'eyebrow' => 'Available on Android & iOS',
        'title' => 'Download the Zaheed app',
        'subtitle' => 'Get our products and the latest deals right on your phone. Choose your store below to get started.',
        'scan_title' => 'Scan to download',
        'scan_text' => 'Point your phone camera at the code and we will take you to the right store.',
    ],

    // sec_digital_products
    'sec_digital_products' => [
        'title' => 'Digital Products',
    ],

    // sec product
    'sec_store' => [
        'title' => 'Stores that cooperate with us',
    ],


    'sec_get_app_download' => [
        'title' => 'Get our free mobile app now!',
        'description' => "We're confident that you'll love the great deals and personalized experience that we offer.",
        'store_badge_1' => 'Get the app from',
        'store_badge_2' => 'Get the app from',
    ],


    'sec_massage' => [
        'title' => "How does Zaheed aid store owners?",
        'content' => "Boosts your communication with your customers and streamlines the process of delivering promotions to them directly.",
        'become_partner' => "Become a partner",
    ],


    'footer' => [
        'title' => "Ready to contact with you 24/7",
        'content' => "We're confident that you'll love the great deals and personalized experience that we offer. If you have any questions or feedback, please don't hesitate to contact us.",
        'help_title' => "How May We Help You?",
        'name_placeholder' => "Name",
        'email_placeholder' => "Email",
        'message_placeholder' => "Tell us more about your problem or ask a question...",
        'contact_button' => "Contact Us",
        'logo_alt' => "Logo",
        'location_icon' => "Riyadh, Saudi Arabia",
        'email_icon' => "info@zaheed.sa",
        'sitemap_title' => "Sitemap",
        'home' => "Home",
        'about' => "About",
        'service' => "Service",
        'privacy_policy' => "Privacy Policy",
        'contacts' => "Contacts",
        'copyright' => "&copy; 2023 Saving Solutions Company for information technology.",
        'terms_conditions' => 'Terms And Conditions',
        'delete_account' => 'Delete Account',
    ],

    'partner_registration' => [
        'file_type' => 'The :attribute must be a PDF, JPG or PNG file.',
        'file_size' => 'The :attribute must not be larger than 5 MB.',
        'file_fields' => [
            'commercial_no_file' => 'commercial register file',
            'vat_no_file' => 'VAT certificate file',
            'iban_file' => 'IBAN certificate file',
            'other_file_1' => 'first additional file',
            'other_file_2' => 'second additional file',
        ],
        'attract_new_customers' => 'Attract New Customers',
        'business_size_message' => "Large, medium, or small business? You're at the right place!",
        'registration_title' => 'New Partner Registration',
        'basic_information' => 'Basic Information',
        'store_name_english' => 'Store name in English',
        'store_name_arabic' => 'Store name in Arabic',
        'category' => 'Store Type',
        'select_category' => 'Select a store type',
        'number_of_branches' => 'Number of branches',
        'user_name_english' => 'User Name (English)',
        'user_name_arabic' => 'User Name (Arabic)',
        'email' => 'Email',
        'city' => 'City',
        'select_city' => 'Select a city',
        'next' => 'Next',
        'company_information' => 'Company information',
        'fill_official_data' => 'You need to fill official company data',
        'official_company_name_english' => 'Official company name in English',
        'official_company_name_arabic' => 'Official company name in Arabic',
        'commercial_register' => 'Commercial Registration Number',
        'tax_number' => 'Tax number',
        'phone_number' => 'Phone Number',
        'enter_name' => 'Enter Name',
        'enter_number' => 'Enter Number',
        'enter_commercial_register' => 'Enter commercial registration number',
        'enter_tax_number' => 'Enter tax number',
        'enter_email' => 'Enter email',
        'enter_contact_name' => 'Enter name',
        'enter_position' => 'Enter position',
        'enter_phone_number' => '0561234567',
        'phone_invalid' => 'Phone number is invalid',
        'contact_name' => 'Name',
        'position' => 'Position',
        'official_papers' => 'Official Papers',
        'fill_official_company_data' => 'You need to fill official company data',
        'cr_number_of_maroof' => 'CR Number of Maroof',
        'vat_registration_number' => 'VAT Registration Number',
        'iban' => 'IBAN',
        'enter_iban' => 'Enter IBAN',
        'drop_files_here' => 'Drop your files here',
        'browse_files_from_computer' => 'Browse files from your computer',
        'confirm' => 'Confirm',
        'store_name_type' => 'Your Store Name And Type',
        'user_name_ar' => 'Username in Arabic',
        'user_name_en' => 'Username in English',
        'company_papers' => 'Company Papers',
        'bank_name' => 'Bank Name',
        'select_bank' => 'Select bank name',
        'other_file_1' => 'Other',
        'other_file_2' => 'Other',
    ],

    'please_fill_all_inputs' => 'Please Fill All Inputs',
    'email_invalid' => 'Email Is Invalid',

    'delete_account' => 'Delete Account',
    'delete_account_warning' => 'Are you sure you want to delete your account? This action cannot be undone, and all your data will be permanently removed.',
    'confirm_password' => 'Confirm Password',
    'confirm_password_placeholder' => 'Enter your password to confirm',
    'cancel' => 'Cancel',
    'login' => 'Login',
    'email_or_phone' => 'Email or Phone',
    'password' => 'Password',
    'logout' => 'Logout',
    'get_app' => 'Get App',
];

<?php

namespace App\Support;

use App\Models\Product;

/**
 * Starting copy for product pages, written from each product's own description.
 * Videos come from Holomoc's own channel (youtube.com/@holomoc); products without a matching one have none.
 * Set up, parameters and FAQ are shared by products of the same family.
 * No figures, prices or delivery times: those are confirmed per project.
 * Everything here can be overwritten per product in the admin page builder.
 */
class ProductPages
{
    public static function for(Product $p): array
    {
        $own = self::products()[$p->slug] ?? [];
        $family = self::families()[$own['family'] ?? self::guessFamily($p)];

        return array_merge(self::fallback($p), $family, $own);
    }

    private static function guessFamily(Product $p): string
    {
        return match ($p->category?->section?->slug) {
            'ai-solutions' => 'agent',
            'projection-mapping' => 'projection',
            'display-content' => 'display',
            default => 'interactive',
        };
    }

    /** Used by products added later that have no written copy yet. */
    private static function fallback(Product $p): array
    {
        $summary = trim((string) $p->summary);

        return [
            'hook' => 'Planned around your space and your audience',
            'points' => ['Concept and content design', 'Installation and testing on site', 'Handover and support'],
            'about' => [],
            'uses' => [
                ['Exhibitions and museums', 'Visitors', 'A way to explain a story or a collection that people can stand in front of and take in together.'],
                ['Brand activations', 'Events', 'A focal point that draws people to a booth or a launch and gives them something to remember.'],
                ['Retail and showrooms', 'Customers', 'Show products and information where customers are already looking.'],
            ],
            'features' => [
                ['layers', 'Built for the venue', 'The layout, hardware and content are chosen after looking at the space where it will run.'],
                ['film', 'Your own content', 'Visuals and messages follow your brand and the goal of the installation.'],
                ['sliders', 'One team', 'Design, software and installation are handled together, so the parts fit each other.'],
            ],
            'lead' => $summary,
        ];
    }

    private static function families(): array
    {
        $faq = fn (array $first) => array_merge($first, [
            ['How is the price worked out?', 'It depends on the size of the space, the hardware and how much content has to be made. We prepare a quotation after a short discussion of your brief.'],
            ['How long does a project take?', 'The schedule follows the scope. You receive a timeline together with the proposal, before any work starts.'],
        ]);

        return [
            'agent' => [
                'setup' => [
                    ['chat', 'Your channels and data', 'The chats, documents and records the agent works from, together with your own rules and knowledge base.'],
                    ['cpu', 'The AI agent', 'Reads each request, carries out the task and prepares the result, following the limits you set.'],
                    ['monitor', 'Your team', 'Reviews reports, approves important actions and takes over whenever a person is needed.'],
                ],
                'params' => [
                    ['Deployment', 'Set up around your company processes'],
                    ['What you provide', 'Documents, templates, rules and access to the tools in use'],
                    ['Availability', 'Runs around the clock'],
                    ['Access control', 'Agreed per role during setup'],
                    ['Integrations', 'Confirmed after reviewing your current systems'],
                ],
                'faq' => $faq([
                    ['Does the agent replace our team?', 'No. It takes over repetitive work so your team can spend its time on decisions and on cases that need a person.'],
                    ['What do we need to prepare?', 'Examples of the documents and replies you use today, the rules to follow and a contact person who knows the process.'],
                    ['Can it work with our current tools?', 'We check the tools you use first and confirm which ones can be connected before the work is quoted.'],
                ]),
            ],
            'integration' => [
                'setup' => [
                    ['sliders', 'Devices and systems', 'The equipment or software already in the building that needs to be connected.'],
                    ['cpu', 'AI control layer', 'Understands the request and passes the right instruction to the right system.'],
                    ['touch', 'User interface', 'A screen, voice or phone interface that people use in daily work.'],
                ],
                'params' => [
                    ['Scope', 'Defined per room, floor or department'],
                    ['Compatibility', 'Checked against your existing devices and systems'],
                    ['Network', 'A stable local network on site'],
                    ['Interface', 'Screen, voice or mobile, chosen with you'],
                    ['Data handling', 'Agreed with your team before setup'],
                ],
                'faq' => $faq([
                    ['Do we need to replace our current equipment?', 'Not always. We review what you already have and connect it where the equipment allows.'],
                    ['Who can control it?', 'Access is set up with you, so each user only sees what they need.'],
                    ['What happens if the network is down?', 'We go through the fallback for each function during design, so essential controls stay usable.'],
                ]),
            ],
            'projection' => [
                'setup' => [
                    ['cpu', 'Media server', 'Plays the content and blends the images so several projectors read as one picture.'],
                    ['projector', 'Projectors', 'Positioned and calibrated to cover the walls, floor, dome or object.'],
                    ['film', 'Surface and sound', 'The surface that receives the image, with audio matched to what is on screen.'],
                ],
                'params' => [
                    ['Projection area', 'Sized to the venue after a site survey'],
                    ['Number of projectors', 'Depends on the surface size and brightness needed'],
                    ['Ambient light', 'The darker the room, the richer the picture'],
                    ['Content', 'Custom 2D or 3D animation, or material you supply'],
                    ['Audio', 'Designed to fit the room'],
                    ['Power and mounting', 'Confirmed during the survey'],
                ],
                'faq' => $faq([
                    ['Can it go into an existing room?', 'Usually yes. A site survey shows the throw distance, mounting points and light conditions we have to work with.'],
                    ['Can the content be changed later?', 'Yes. New scenes can be added to the same system without replacing the hardware.'],
                    ['Who looks after it day to day?', 'Your staff can start and stop the show. We show them how during handover.'],
                ]),
            ],
            'interactive' => [
                'setup' => [
                    ['wifi', 'Sensor or camera', 'Reads where people are and how they move, then sends that to the software.'],
                    ['cpu', 'Computer and software', 'Turns movement into an immediate reaction in the game or visual.'],
                    ['projector', 'Display', 'A projector, LED screen or monitor that shows the result where players can see it.'],
                ],
                'params' => [
                    ['Play area', 'Sized to the space after a site survey'],
                    ['Players', 'One or several, depending on the game and area'],
                    ['Ambient light', 'Moderate or low light gives the clearest picture'],
                    ['Content', 'Ready games or custom ones with your brand'],
                    ['Power', 'Mains power close to the installation point'],
                ],
                'faq' => $faq([
                    ['Do players need to wear anything?', 'Most setups read movement directly. If a controller or headset is needed we state it in the proposal.'],
                    ['Can it show our logo and colours?', 'Yes. Branding, characters and messages can be part of the content.'],
                    ['Can it be used for a temporary event?', 'Yes. Tell us the dates and the venue and we check which setup suits a short installation.'],
                ]),
            ],
            'display' => [
                'setup' => [
                    ['monitor', 'Screen', 'The panel or LED surface, chosen for the viewing distance and the light around it.'],
                    ['cpu', 'Player or computer', 'Runs the content and keeps it on schedule.'],
                    ['sliders', 'Content management', 'Where your team updates what is shown, without touching the hardware.'],
                ],
                'params' => [
                    ['Screen size', 'Chosen for the wall and the viewing distance'],
                    ['Location', 'Indoor or outdoor, which decides the brightness class'],
                    ['Orientation', 'Landscape or portrait'],
                    ['Content update', 'Through a content management system or local media'],
                    ['Mounting', 'Wall, ceiling or free standing'],
                ],
                'faq' => $faq([
                    ['Can we change the content ourselves?', 'Yes. We set up a way for your team to update it and show them how to use it.'],
                    ['Can several screens show different content?', 'Yes, when each screen or group has its own player. We plan this with you.'],
                    ['Do you handle installation?', 'Yes. Mounting, cabling and testing are part of the plan we propose.'],
                ]),
            ],
            'content3d' => [
                'setup' => [
                    ['film', '3D assets', 'Models and animation built from your drawings, references or product files.'],
                    ['cpu', 'Configurator or player', 'Shows the model and reacts when the visitor changes an option.'],
                    ['monitor', 'Screen', 'A touch screen, kiosk, display or holographic box where people use it.'],
                ],
                'params' => [
                    ['Source material', 'Drawings, CAD files, photos or samples of the product'],
                    ['Detail level', 'Agreed from a sample before full production'],
                    ['Display', 'Touch screen, kiosk, large display or holobox'],
                    ['Interaction', 'Play only, or with choices for colour, material and parts'],
                    ['Updates', 'New variants can be added later'],
                ],
                'faq' => $faq([
                    ['We have no 3D files yet. Is that a problem?', 'No. We can model from photos, drawings or a physical sample, and agree the level of detail with you first.'],
                    ['Can new variants be added later?', 'Yes. The configurator is built so options can be extended.'],
                    ['Can it run on our own screen?', 'Often yes. Send us the screen details and we confirm before building.'],
                ]),
            ],
        ];
    }

    private static function products(): array
    {
        return [
            'ai-customer-service-agent' => [
                'family' => 'agent',
                'hook' => 'No customer message left waiting',
                'points' => ['Sorts incoming chat, email and messages', 'Answers from your own knowledge base', 'Opens and updates support tickets'],
                'about' => ['Ona is an AI assistant for customer support and CRM. It receives messages from WhatsApp, email, direct messages and live chat, works out what the customer needs and replies using your product knowledge.', 'When a case needs follow up, Ona creates the ticket, sets its priority and keeps the status current, so your team sees one clear list instead of scattered conversations.'],
                'uses' => [
                    ['Product questions', 'Sales enquiries', 'Answers about products and specifications, at any hour, in the channel the customer chose.'],
                    ['Troubleshooting', 'Technical support', 'Walks the customer through steps for technical, billing or shipping problems.'],
                    ['Complaint handling', 'Service team', 'Recognises complaints, logs them and raises the priority of urgent ones.'],
                    ['Renewals and orders', 'Retention', 'Spots purchase and renewal intent and passes it to the right person.'],
                ],
                'features' => [
                    ['chat', 'All channels in one queue', 'Incoming conversations are captured and categorised automatically.'],
                    ['search', 'Understands intent', 'Separates enquiries, complaints, purchases, renewals and escalations.'],
                    ['check', 'Ticket automation', 'Creates tickets from conversations and updates them without manual entry.'],
                    ['chart', 'Insight and summaries', 'Turns complaint patterns and case histories into short reports.'],
                ],
            ],
            'ai-marketing-agent' => [
                'family' => 'agent',
                'hook' => 'Campaigns that keep moving every day',
                'points' => ['Writes campaign and content briefs', 'Manages the content calendar', 'Publishes and tracks performance'],
                'about' => ['Ray is an AI digital marketing assistant. It helps your team plan, run and measure marketing in one structured system instead of many spreadsheets and documents.', 'Ray prepares briefs, keeps the content calendar, follows production and posts according to the plan, while your team concentrates on strategy and creative direction.'],
                'uses' => [
                    ['Campaign planning', 'Marketing team', 'Campaign briefs drawn from your product knowledge.'],
                    ['Social media routine', 'Instagram, TikTok, YouTube', 'A calendar across platforms with posting that follows the brief.'],
                    ['Search content', 'Website and blog', 'Draft articles written to support search visibility.'],
                    ['Competitor review', 'Strategy', 'Regular looks at what competitors publish, so plans can be adjusted.'],
                ],
                'features' => [
                    ['news', 'Briefs on demand', 'Briefs for social media, advertising and the creative team.'],
                    ['calendar', 'One content calendar', 'Every platform and publishing date in a single view.'],
                    ['sliders', 'Production tracking', 'See which pieces are drafted, in review or ready.'],
                    ['chart', 'Performance reporting', 'Results gathered into reports your team can act on.'],
                ],
            ],
            'ai-legal-agent' => [
                'family' => 'agent',
                'hook' => 'Contracts and risks in one orderly place',
                'points' => ['Drafts agreements from your templates', 'Tracks contract validity', 'Keeps a risk register up to date'],
                'about' => ['Rea is an AI assistant for legal compliance. It helps manage contracts and legal documents, records revisions and keeps an eye on risk across clients, vendors, partners and projects.', 'Rea supports the administration around legal work. Advice and final approval stay with your legal counsel.'],
                'uses' => [
                    ['Client and vendor agreements', 'Operations', 'Prepare and organise agreements and watch their expiry dates.'],
                    ['Freelancer and NDA documents', 'HR and projects', 'Produce agreements that fit each engagement.'],
                    ['Scope changes', 'Project teams', 'Record change requests and addenda so the history stays clear.'],
                    ['Compliance follow up', 'Management', 'Work through compliance checklists and see what is still open.'],
                ],
                'features' => [
                    ['news', 'Master contracts', 'Company templates kept and reused consistently.'],
                    ['search', 'Contract tracker', 'Every contract searchable in one central list.'],
                    ['shield', 'Risk register', 'Company and project risks recorded and updated.'],
                    ['check', 'Compliance checklist', 'Operational obligations followed item by item.'],
                ],
            ],
            'ai-finance-agent' => [
                'family' => 'agent',
                'hook' => 'Less spreadsheet work, clearer numbers',
                'points' => ['Prepares quotations and invoices', 'Reads receipts and reimbursements', 'Watches unpaid bills and budgets'],
                'about' => ['Eva is an AI finance assistant for the repetitive side of finance: quotations, invoices, purchase orders, expense records and reports.', 'With the routine handled, your finance team has more time to analyse figures and make decisions. Payments and approvals remain under your control.'],
                'uses' => [
                    ['Quotations and invoices', 'Sales and finance', 'Draft documents in minutes from your price list and templates.'],
                    ['Purchasing', 'Procurement', 'Receive purchase requests and turn them into purchase orders.'],
                    ['Claims and cash advances', 'Employees', 'Read receipts and keep reimbursement records in order.'],
                    ['Project budgets', 'Project managers', 'Follow budget against spending for projects and operations.'],
                ],
                'features' => [
                    ['news', 'Document drafting', 'Quotations, invoices and purchase orders prepared consistently.'],
                    ['search', 'Receipt reading', 'Details taken from receipts and notes without retyping.'],
                    ['clock', 'Payment monitoring', 'Outstanding payments and bills kept visible.'],
                    ['chart', 'Financial views', 'Charts that show where money is coming from and going.'],
                ],
            ],
            'ai-admin-agent' => [
                'family' => 'agent',
                'hook' => 'Daily administration that keeps itself in order',
                'points' => ['Turns meetings into notes and actions', 'Writes weekly status reports', 'Files and archives documents'],
                'about' => ['Ola is an AI admin assistant that documents and automates daily company operations, from meeting notes to asset records.', 'Your team spends less time on paperwork and more on coordination and delivery.'],
                'uses' => [
                    ['Meeting follow up', 'All teams', 'Notes, action items and reminders after each meeting.'],
                    ['Project reporting', 'Project managers', 'Briefs and weekly status reports based on current progress.'],
                    ['Onboarding and announcements', 'HR', 'Prepare and send emails and company announcements.'],
                    ['Inventory records', 'General affairs', 'Keep track of which assets are assigned to whom.'],
                ],
                'features' => [
                    ['news', 'Meeting notes', 'Written from the outcome of each meeting.'],
                    ['check', 'Action tracker', 'Tasks and follow ups stay visible until done.'],
                    ['layers', 'Document archive', 'Review, store and file documents in a consistent way.'],
                    ['calendar', 'Scheduling', 'Meeting schedules and follow ups with the people involved.'],
                ],
            ],
            'smart-home-system-holozero' => [
                'family' => 'integration',
                'video' => 'https://www.youtube.com/watch?v=JnkzoJM5hxs',
                'hook' => 'One assistant for the whole room',
                'points' => ['Lighting control', 'Device control', 'Room temperature control'],
                'about' => ['HoloZero is a smart home system with AI built in. It connects the functions of the devices in a house so lighting, equipment and room temperature can be controlled together.'],
                'uses' => [
                    ['Private homes', 'Residents', 'Control everyday comfort from one place.'],
                    ['Show units', 'Property developers', 'Let buyers experience a connected home during the visit.'],
                    ['Meeting and guest rooms', 'Offices and hotels', 'Set lights, screens and temperature for each use.'],
                ],
                'features' => [
                    ['sliders', 'Lighting', 'Switch and adjust lights by room or scene.'],
                    ['monitor', 'Connected devices', 'Operate supported equipment from the same system.'],
                    ['clock', 'Temperature and routines', 'Keep rooms comfortable according to how they are used.'],
                    ['chat', 'Ask for what you need', 'Give instructions naturally instead of hunting for switches.'],
                ],
            ],
            'ai-medical-assistant' => [
                'family' => 'integration',
                'hook' => 'Shorter queues at the administration desk',
                'points' => ['Connects to the hospital management system', 'Guides patients through administration', 'Supports staff workflow'],
                'about' => ['HoloMedis is an AI assistant integrated into a hospital management system. It supports administration workflows and helps patients with registration and information.', 'It is an administrative assistant. It does not diagnose and does not replace medical staff.'],
                'uses' => [
                    ['Patient registration', 'Front office', 'Guide patients through the steps and collect the details needed.'],
                    ['Information desk', 'Visitors', 'Answer questions about schedules, departments and procedures.'],
                    ['Staff workflow', 'Administration', 'Reduce repeated data entry between the desk and the system.'],
                ],
                'features' => [
                    ['chat', 'Patient facing assistant', 'Clear answers and guidance during administration.'],
                    ['layers', 'System integration', 'Works with the data in your hospital management system.'],
                    ['shield', 'Controlled access', 'Who sees which information is agreed with the hospital.'],
                    ['chart', 'Workflow visibility', 'See where requests gather and where time is lost.'],
                ],
            ],
            'immersive-room' => [
                'family' => 'projection',
                'video' => 'https://www.youtube.com/watch?v=5SsDxTvDUxU',
                'hook' => 'Visitors step inside the story',
                'points' => ['Walls and floor become one scene', 'Synchronised sound and animation', 'Optional interaction'],
                'about' => ['The Immersive Room turns walls, floors and surrounding surfaces into one visual environment. Instead of reading panels or watching a single screen, visitors walk through projected stories and themed spaces.', 'It combines multi surface projection, synchronised audio and animated storytelling, with interactive elements where they help the story.'],
                'uses' => [
                    ['Museums and galleries', 'Permanent exhibits', 'Present history, art or science as a place visitors can walk through.'],
                    ['Visitor and science centres', 'Education', 'Explain processes and scale in a way a panel cannot.'],
                    ['Cultural installations', 'Public', 'Bring a local story to life with image and sound together.'],
                    ['Brand exhibitions', 'Campaigns', 'A memorable room that people want to photograph and share.'],
                ],
                'features' => [
                    ['projector', 'Multi surface projection', 'Several surfaces blended into a continuous picture.'],
                    ['film', 'Animated storytelling', 'Content written and animated for your subject.'],
                    ['play', 'Synchronised audio', 'Sound timed to what happens around the visitor.'],
                    ['touch', 'Optional interaction', 'Surfaces that respond to presence or touch.'],
                ],
            ],
            'dome-projection-mapping' => [
                'family' => 'projection',
                'hook' => 'A picture that surrounds the audience',
                'points' => ['Made for domes and curved surfaces', 'Images blended and corrected to the curve', 'Content built for the format'],
                'about' => ['Dome projection puts the image on a dome or curved surface so it surrounds the audience and draws them into the content.', 'Each projector is warped and blended to the shape of the surface, and the content is composed for viewing from below and all around.'],
                'uses' => [
                    ['Planetariums', 'Education', 'Sky, space and science programmes on the full dome.'],
                    ['Museums', 'Exhibitions', 'A themed gallery where the ceiling is part of the story.'],
                    ['Themed installations', 'Attractions', 'A signature attraction that is hard to reproduce at home.'],
                    ['Brand experiences', 'Events', 'A temporary dome for launches and immersive presentations.'],
                ],
                'features' => [
                    ['globe', 'Full dome coverage', 'The image follows the curve without visible seams as the goal of calibration.'],
                    ['sliders', 'Warping and blending', 'Geometry corrected so lines stay true on a curved surface.'],
                    ['film', 'Dome content', 'Animation made for this format, or your existing material adapted.'],
                    ['play', 'Surround audio', 'Sound that matches the direction of the action.'],
                ],
            ],
            'interactive-floor-mapping' => [
                'family' => 'interactive',
                'video' => 'https://www.youtube.com/watch?v=KyrwrZXMlCM',
                'hook' => 'The floor answers every step',
                'points' => ['Reacts to movement', 'Ready or custom content', 'Fits events and permanent spaces'],
                'about' => ['Interactive Floor Mapping projects images onto the floor that respond to the people walking, jumping or playing on it.', 'It turns movement into part of the experience, which encourages people to take part instead of only watching.'],
                'uses' => [
                    ['Public events and exhibitions', 'Visitors', 'Stops passers by and keeps them at the stand longer.'],
                    ['Brand activations', 'Campaigns', 'Logos and products that move when people step on them.'],
                    ['Family and children areas', 'Malls and play centres', 'Active games that need no handheld device.'],
                    ['Lobbies and corridors', 'Public buildings', 'A lively welcome along the path people already walk.'],
                ],
                'features' => [
                    ['wifi', 'Motion sensing', 'The sensor follows steps and body movement.'],
                    ['gamepad', 'Games and effects', 'Ripples, scattering objects and simple games.'],
                    ['film', 'Branded content', 'Your colours, characters and messages.'],
                    ['projector', 'Nothing on the floor', 'Projector and sensor are mounted above, so the floor stays clear.'],
                ],
            ],
            'live-performance-visuals' => [
                'family' => 'projection',
                'video' => 'https://www.youtube.com/watch?v=g_3g0yeQLSk',
                'hook' => 'Visuals that move with the music',
                'points' => ['Custom motion graphics', 'Synchronised with sound', 'For projection and LED screens'],
                'about' => ['Concert, DJ and live performance visuals combine projection, motion graphics, sound synchronisation and stage design to raise the atmosphere of a show.', 'Content is designed around the artist, theme, music genre, stage layout and audience size.'],
                'uses' => [
                    ['Concerts and DJ sets', 'Artists', 'Backdrops that follow the energy of each song.'],
                    ['Music festivals', 'Organisers', 'A consistent visual identity across a full line up.'],
                    ['Theatre productions', 'Stage', 'Scenery that changes with the story.'],
                    ['Live entertainment events', 'Brands and venues', 'Stage and venue surfaces that become part of the performance.'],
                ],
                'features' => [
                    ['film', 'Original visuals', 'Created for the event and not taken from a generic library.'],
                    ['play', 'Sound synchronisation', 'Cues and movement timed to the music.'],
                    ['monitor', 'Flexible output', 'Projection mapping, LED screens, immersive projection or a mix.'],
                    ['sliders', 'Show operation', 'Cues arranged so the operator can follow the set live.'],
                ],
            ],
            'led-display-installation-custom-contents' => [
                'family' => 'display',
                'video' => 'https://www.youtube.com/watch?v=ydt9Fp3MySw',
                'hook' => 'Large, bright and visible from far away',
                'points' => ['Indoor and outdoor screens', 'System planning and installation', 'Content and CMS setup'],
                'about' => ['LED displays deliver bright, scalable visuals for retail spaces, malls, event venues, corporate areas and public places.', 'Holomoc supports the whole project: system planning, installation, content integration, control system and CMS setup.'],
                'uses' => [
                    ['Promotional campaigns', 'Retail and malls', 'Offers and launches that are seen across a large space.'],
                    ['Live event visuals', 'Venues', 'Stage backdrops and live feeds.'],
                    ['Digital menus and information', 'Commercial spaces', 'Prices and notices that change through the day.'],
                    ['Brand storytelling', 'Corporate areas', 'A large canvas for company films and campaigns.'],
                ],
                'features' => [
                    ['monitor', 'Scalable size', 'Modules arranged to fit the wall or structure.'],
                    ['sun', 'High brightness', 'Chosen to suit the light where it is installed.'],
                    ['sliders', 'Control system', 'Content scheduling and playback managed centrally.'],
                    ['film', 'Content production', 'Visuals made for the exact shape of your screen.'],
                ],
            ],
            'interactive-kiosk-for-pos-directory' => [
                'family' => 'display',
                'video' => 'https://www.youtube.com/watch?v=ssjeAhzozJc',
                'hook' => 'Let visitors serve themselves',
                'points' => ['Ordering and payment', 'Directory and wayfinding', 'Registration and queue'],
                'about' => ['The interactive kiosk brings self service and easy access to information into one touch point.', 'Holomoc develops the software, interface, CMS and system integrations behind the hardware, so content and services stay easy to manage.'],
                'uses' => [
                    ['Food and retail ordering', 'Customers', 'Browse, order and pay without waiting at the counter.'],
                    ['Tenant directory', 'Malls and buildings', 'Find a shop or office and see the way there.'],
                    ['Visitor registration', 'Offices', 'Sign in and receive what is needed for the visit.'],
                    ['Queue management', 'Service counters', 'Take a number and know what comes next.'],
                ],
                'features' => [
                    ['touch', 'Clear touch interface', 'Designed so first time users can manage without help.'],
                    ['sliders', 'CMS', 'Update menus, tenants and promotions from your side.'],
                    ['layers', 'Integrations', 'Connected to the systems you use, such as payment or queue.'],
                    ['pin', 'Wayfinding', 'Maps and directions that match your floor plan.'],
                ],
            ],
            'touch-sensor-display' => [
                'family' => 'display',
                'video' => 'https://www.youtube.com/watch?v=ssjeAhzozJc',
                'hook' => 'Content people can reach out and touch',
                'points' => ['Touch or sensor input', 'Built for product stories', 'Content you can update'],
                'about' => ['Touch and sensor displays let people engage directly with digital content, which makes information easier to explore and remember.'],
                'uses' => [
                    ['Product showcases', 'Showrooms', 'Compare models and open details on demand.'],
                    ['Brand activations', 'Events', 'Quizzes and small games that collect attention.'],
                    ['Educational displays', 'Museums and schools', 'Visitors choose what to read and see next.'],
                ],
                'features' => [
                    ['touch', 'Touch input', 'Direct and familiar, like using a phone.'],
                    ['wifi', 'Sensor triggers', 'Content can react when someone approaches or picks up an item.'],
                    ['film', 'Rich media', 'Video, images, 3D views and text in one interface.'],
                    ['sliders', 'Easy updates', 'Refresh products and messages without rebuilding.'],
                ],
            ],
            'digital-signage' => [
                'family' => 'display',
                'video' => 'https://www.youtube.com/watch?v=s2jakLWMwno',
                'hook' => 'Messages that change when you need them to',
                'points' => ['Promotions and visual content', 'Scheduled playback', 'Updates in real time'],
                'about' => ['Digital signage uses dynamic screens to communicate brand messages, promotions and visual content in commercial and public spaces.', 'Content can be updated in real time to support a campaign or an event.'],
                'uses' => [
                    ['Storefronts', 'Retail', 'Catch attention from outside the shop.'],
                    ['Campaign periods', 'Marketing', 'Switch all screens to a new message at once.'],
                    ['Event guidance', 'Venues', 'Schedules and directions that follow the programme.'],
                ],
                'features' => [
                    ['monitor', 'Dynamic visuals', 'Video and motion that hold attention better than printed posters.'],
                    ['calendar', 'Scheduling', 'Set what plays on which day and hour.'],
                    ['globe', 'Central updates', 'Manage screens in different places from one system.'],
                    ['film', 'Brand presence', 'Layouts that keep your identity consistent.'],
                ],
            ],
            'information-display' => [
                'family' => 'display',
                'hook' => 'Information people can read at a glance',
                'points' => ['Schedules and announcements', 'Directories and service information', 'Simple updates'],
                'about' => ['Information displays present schedules, announcements, directories and service information in a clear, structured way.', 'They help an organisation deliver consistent information and change it whenever needed.'],
                'uses' => [
                    ['Schedules', 'Schools and venues', 'Timetables and room use that stay current.'],
                    ['Announcements', 'Offices', 'Company news in shared areas.'],
                    ['Service information', 'Public counters', 'Requirements and steps shown while people wait.'],
                ],
                'features' => [
                    ['monitor', 'Readable layout', 'Type size and contrast planned for the viewing distance.'],
                    ['news', 'Structured content', 'Templates for schedules, notices and directories.'],
                    ['clock', 'Timely updates', 'Change information as soon as it changes.'],
                    ['sliders', 'Simple management', 'Staff can edit without design skills.'],
                ],
            ],
            '3d-kitchen-configurator' => [
                'family' => 'content3d',
                'video' => 'https://www.youtube.com/watch?v=gscTh-H9NWY',
                'hook' => 'See the design before it is built',
                'points' => ['Layouts and materials', 'Finishes and components', 'Made for consultations'],
                'about' => ['An interactive 3D configurator for kitchen layouts, materials, finishes and components.', 'It helps customers explore options visually and decide with confidence before production starts.'],
                'uses' => [
                    ['Kitchen and interior brands', 'Sales', 'Show the range without building every combination.'],
                    ['Design consultations', 'Studios', 'Try changes together with the client on screen.'],
                    ['Property and lifestyle exhibitions', 'Events', 'An interactive stand that invites visitors to design.'],
                ],
                'features' => [
                    ['cube', 'Real time 3D', 'View the design from different angles.'],
                    ['sliders', 'Options', 'Swap materials, finishes and components.'],
                    ['touch', 'Guided choices', 'A simple flow that customers can follow themselves.'],
                    ['download', 'Shareable result', 'The chosen setup can be saved for the quotation, if required.'],
                ],
            ],
            '3d-car-configurator' => [
                'family' => 'content3d',
                'video' => 'https://www.youtube.com/watch?v=GmADgqkXy6Q',
                'hook' => 'Every option, without every unit on the floor',
                'points' => ['Vehicle colours and variants', 'Works on touch screens', 'For showrooms and exhibitions'],
                'about' => ['The car configurator lets customers see vehicle options clearly without needing physical units on display.'],
                'uses' => [
                    ['Automotive showrooms', 'Sales', 'Show colours and variants that are not in stock.'],
                    ['Exhibitions', 'Motor shows', 'Visitors build their own version at the stand.'],
                    ['Digital sales tools', 'Sales team', 'Present options on a screen during a meeting.'],
                ],
                'features' => [
                    ['cube', '3D vehicle view', 'Rotate and look closer at the model.'],
                    ['sliders', 'Variant selection', 'Change colour, wheels and trim.'],
                    ['touch', 'Touch friendly', 'Built for quick use by visitors.'],
                    ['film', 'Presentation mode', 'Plays highlights while nobody is using it.'],
                ],
            ],
            'holobox-showcase-static-or-interactive' => [
                'family' => 'content3d',
                'video' => 'https://www.youtube.com/watch?v=nMkbOP5ZyRU',
                'hook' => 'A product that seems to float in front of you',
                'points' => ['Static or interactive', 'Needs little floor space', 'Custom 3D animation'],
                'about' => ['Holobox showcases turn products or digital content into a visual focal point without needing a large space.', 'They can loop an animation or respond to the visitor.'],
                'uses' => [
                    ['Product showcases', 'Launches', 'Show the parts and features of an object from all sides.'],
                    ['Retail and showrooms', 'Stores', 'A compact display that stops people.'],
                    ['Exhibitions and activations', 'Events', 'A centrepiece for a booth.'],
                ],
                'features' => [
                    ['cube', 'Depth effect', 'Content appears to sit inside the box.'],
                    ['film', '3D animation', 'Made from your product or idea.'],
                    ['touch', 'Interactive option', 'Visitors choose what to see.'],
                    ['layers', 'Compact', 'Fits where a large installation cannot.'],
                ],
            ],
            'padel-simulator-vr' => [
                'family' => 'interactive',
                'hook' => 'A padel rally without the court',
                'points' => ['Virtual reality play', 'Rallies and competition', 'Fits compact venues'],
                'about' => ['Padel VR brings the energy of padel into a virtual environment. Players rally, compete and practise their reactions without a full physical court.'],
                'uses' => [
                    ['Sports clubs and padel courts', 'Members', 'Something to play while courts are busy.'],
                    ['Entertainment venues and malls', 'Public', 'A social game that draws a crowd.'],
                    ['Corporate events', 'Teams', 'Friendly tournaments with a scoreboard.'],
                    ['Fitness and training spaces', 'Coaches', 'Reaction practice in a small area.'],
                ],
                'features' => [
                    ['headset', 'Immersive view', 'The court surrounds the player.'],
                    ['gamepad', 'Game modes', 'Casual rallies and competitive matches.'],
                    ['chart', 'Scoring', 'Results that encourage another round.'],
                    ['users', 'Spectator screen', 'Friends can follow the match on a display.'],
                ],
            ],
            'golf-simulator' => [
                'family' => 'interactive',
                'hook' => 'Play a round indoors',
                'points' => ['Realistic course visuals', 'Driving range and challenges', 'Scoring and branding'],
                'about' => ['The golf simulator uses launch monitors, tracking sensors and course visuals so players can practise swings, play virtual rounds and compete without a full golf course.'],
                'uses' => [
                    ['Entertainment and sports venues', 'Guests', 'Golf all year and in any weather.'],
                    ['Hotels and corporate spaces', 'Guests and staff', 'A leisure facility in a single room.'],
                    ['Events and activations', 'Brands', 'Closest to pin and long drive contests with prizes.'],
                ],
                'features' => [
                    ['globe', 'Course simulation', 'Virtual rounds with realistic visuals.'],
                    ['rocket', 'Shot tracking', 'Sensors read the swing and show the flight.'],
                    ['chart', 'Challenges and scores', 'Driving range, closest to pin and long drive modes.'],
                    ['film', 'Custom branding', 'Your identity inside the experience.'],
                ],
            ],
            'racing-simulator' => [
                'family' => 'interactive',
                'video' => 'https://www.youtube.com/watch?v=8qx65jESsp4',
                'hook' => 'Feel the race from the driver seat',
                'points' => ['Vehicle controls and motion feedback', 'Single or multiplayer', 'Leaderboards'],
                'about' => ['The racing simulator delivers a driving experience with vehicle controls, immersive visuals, motion feedback and competitive play.', 'Players race on virtual tracks, challenge friends, improve lap times or join a tournament.'],
                'uses' => [
                    ['Entertainment venues', 'Public', 'A repeat play attraction.'],
                    ['Showrooms', 'Automotive brands', 'Let visitors drive your vehicle virtually.'],
                    ['Esports activations', 'Competitions', 'Timed events with a live leaderboard.'],
                    ['Corporate events', 'Teams', 'A friendly contest between colleagues.'],
                ],
                'features' => [
                    ['gamepad', 'Wheel and pedals', 'Controls that feel close to driving.'],
                    ['headset', 'Immersive visuals', 'Wide screens or headset, depending on the setup.'],
                    ['chart', 'Leaderboard', 'Lap times ranked for everyone to see.'],
                    ['film', 'Branded content', 'Vehicles, tracks and visuals with your identity.'],
                ],
            ],
            'holo-x-console' => [
                'family' => 'interactive',
                'video' => 'https://www.youtube.com/watch?v=XimcqToQo9M',
                'hook' => 'Play with your whole body',
                'points' => ['No controller needed', 'Gesture games by Holomoc', 'One ready to use unit'],
                'about' => ['Holo X is a compact motion gaming console. Depth cameras, LiDAR or gesture sensing detect the player and turn movement into game action.', 'It comes with a growing library of Holomoc gesture games for children, families, schools, events and public spaces.'],
                'uses' => [
                    ['Schools', 'Children', 'Active play during breaks or lessons.'],
                    ['Family areas', 'Malls and hotels', 'Entertainment without complex setup.'],
                    ['Events and activations', 'Brands', 'Branded games with a scoreboard.'],
                ],
                'features' => [
                    ['wifi', 'Gesture sensing', 'Move, reach, dodge and jump to play.'],
                    ['gamepad', 'Game library', 'Selections that suit the venue or event.'],
                    ['users', 'Multiplayer', 'Play together and compare scores.'],
                    ['layers', 'All in one', 'Compact hardware that is quick to place.'],
                ],
            ],
            'holo-wall' => [
                'family' => 'interactive',
                'video' => 'https://www.youtube.com/watch?v=okKJhlqt5qY',
                'hook' => 'Throw, kick and score on the wall',
                'points' => ['Ball and movement games', 'Team competition', 'Scores and leaderboards'],
                'about' => ['Holo Wall is an interactive wall game system that turns physical activity into digital gameplay. Players use balls and body movement to control games on the wall.'],
                'uses' => [
                    ['Schools and sports venues', 'Students and athletes', 'Target and reaction games that get people moving.'],
                    ['Family entertainment centres', 'Families', 'Games for several players at once.'],
                    ['Malls, hotels and events', 'Visitors', 'An active attraction for activations.'],
                ],
                'features' => [
                    ['touch', 'Impact detection', 'The wall registers where the ball hits.'],
                    ['gamepad', 'Many games', 'Penalty shootouts, football tic tac toe, golf and target challenges.'],
                    ['chart', 'Scoring', 'Leaderboards for team competition.'],
                    ['film', 'Branded content', 'Games dressed in your campaign.'],
                ],
            ],
            'custom-made-activation-games' => [
                'family' => 'interactive',
                'video' => 'https://www.youtube.com/watch?v=-XcfXvdZsQA',
                'hook' => 'A game made for your message',
                'points' => ['Built around your brand', 'Matched to the event goal', 'Interaction level of your choice'],
                'about' => ['Custom activation games are designed around your brand identity and message, your event objective or promotion theme, and the level of interaction you want.', 'The result is an experience that feels relevant and has a purpose.'],
                'uses' => [
                    ['Product launches', 'Brands', 'Players learn about the product by playing with it.'],
                    ['Exhibition booths', 'Visitors', 'Draw a queue and start conversations.'],
                    ['Campaign events', 'Public', 'Score, reward and share.'],
                ],
                'features' => [
                    ['film', 'Original design', 'Art, characters and rules made for you.'],
                    ['touch', 'Choice of input', 'Touch screen, gesture, sensor or physical objects.'],
                    ['chart', 'Results', 'Scores and participation can be recorded if required.'],
                    ['sliders', 'Flexible difficulty', 'Short rounds that suit event crowds.'],
                ],
            ],
        ];
    }
}

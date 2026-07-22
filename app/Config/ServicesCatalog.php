<?php

namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class ServicesCatalog extends BaseConfig
{
    /**
     * @var list<array{
     *     slug: string,
     *     title: string,
     *     short: string,
     *     icon: string,
     *     image: string,
     *     overview: string,
     *     features: list<string>,
     *     deliverables: list<string>
     * }>
     */
    public array $services = [
        [
            'slug'         => 'software-development',
            'title'        => 'Software Development',
            'short'        => 'Custom software solutions built to automate business processes, improve efficiency, and support long-term growth.',
            'icon'         => 'icon-development',
            'image'        => '/assets/images/services/01_services.jpg',
            'overview'     => 'We design and build tailored software that fits how your business actually works — not the other way around. From internal tools and workflow automation to customer-facing platforms, our development team delivers reliable, maintainable solutions that scale with your organization.',
            'features'     => [
                'Custom business applications and internal tools',
                'Process automation and workflow optimization',
                'API development and third-party integrations',
                'Legacy system modernization',
                'Agile delivery with clear milestones and reporting',
            ],
            'deliverables' => [
                'Requirements analysis and solution architecture',
                'UI/UX design and prototyping',
                'Development, testing, and deployment',
                'Documentation and team handover',
                'Ongoing support and feature enhancements',
            ],
        ],
        [
            'slug'         => 'systems-development',
            'title'        => 'Systems Development',
            'short'        => 'Enterprise systems designed to manage operations, streamline workflows, and improve organizational productivity.',
            'icon'         => 'icon-big-data',
            'image'        => '/assets/images/services/02_services.jpg',
            'overview'     => 'Our systems development practice helps organizations unify operations under robust, integrated platforms. We build ERP modules, inventory systems, HR platforms, and other enterprise-grade solutions that connect departments and give leadership real-time visibility.',
            'features'     => [
                'Enterprise resource planning (ERP) modules',
                'Inventory and asset management systems',
                'HR, payroll, and workforce management',
                'Multi-branch and multi-location support',
                'Role-based access and audit trails',
            ],
            'deliverables' => [
                'Business process mapping and gap analysis',
                'System design and database architecture',
                'Phased implementation and data migration',
                'Staff training and change management',
                'Post-launch monitoring and optimization',
            ],
        ],
        [
            'slug'         => 'application-development',
            'title'        => 'Application Development',
            'short'        => 'Mobile and desktop applications engineered for performance, scalability, and exceptional user experience.',
            'icon'         => 'icon-mobile-app',
            'image'        => '/assets/images/services/03_services.jpg',
            'overview'     => 'Whether you need a mobile app for field teams, a desktop utility for operations, or a cross-platform product for customers, we build applications that are fast, intuitive, and secure. We support iOS, Android, Windows, and web-based progressive apps.',
            'features'     => [
                'Native and cross-platform mobile apps',
                'Desktop applications for Windows and macOS',
                'Offline-first and sync-capable designs',
                'Push notifications and real-time updates',
                'App store deployment and compliance support',
            ],
            'deliverables' => [
                'Product discovery and user journey mapping',
                'Wireframes and interactive prototypes',
                'Full-stack development and QA testing',
                'App store submission and release management',
                'Analytics integration and performance tuning',
            ],
        ],
        [
            'slug'         => 'website-development',
            'title'        => 'Website Development',
            'short'        => 'Professional websites and web platforms designed to strengthen your digital presence and brand identity.',
            'icon'         => 'icon-computing',
            'image'        => '/assets/images/services/04_services.jpg',
            'overview'     => 'Your website is often the first impression customers have of your business. We create responsive, SEO-friendly websites and web applications that reflect your brand, convert visitors into leads, and integrate with the tools you already use.',
            'features'     => [
                'Corporate and portfolio websites',
                'E-commerce and online booking platforms',
                'Content management systems (CMS)',
                'Landing pages and marketing microsites',
                'Performance optimization and SEO foundations',
            ],
            'deliverables' => [
                'Brand-aligned design and responsive layouts',
                'CMS setup and content structure',
                'Contact forms, analytics, and CRM integration',
                'SSL, hosting guidance, and launch support',
                'Maintenance plans and content updates',
            ],
        ],
        [
            'slug'         => 'network-setup-management',
            'title'        => 'Network Setup & Management',
            'short'        => 'Reliable network infrastructure solutions including design, deployment, monitoring, and maintenance.',
            'icon'         => 'icon-network-1',
            'image'        => '/assets/images/services/01_services.jpg',
            'overview'     => 'A well-designed network is the backbone of every modern business. We plan, install, and manage wired and wireless networks for offices, campuses, and remote sites — ensuring uptime, security, and room to grow.',
            'features'     => [
                'LAN/WAN design and structured cabling',
                'Wi-Fi planning and enterprise access points',
                'VPN and remote access solutions',
                'Network monitoring and performance tuning',
                'Hardware procurement and vendor coordination',
            ],
            'deliverables' => [
                'Site survey and network assessment',
                'Network topology and equipment specification',
                'Installation, configuration, and testing',
                'Documentation and network diagrams',
                'Managed monitoring and incident response',
            ],
        ],
        [
            'slug'         => 'security-systems-cybersecurity',
            'title'        => 'Security Systems & Cybersecurity',
            'short'        => 'Comprehensive security solutions that protect your business assets, networks, and sensitive information.',
            'icon'         => 'icon-security',
            'image'        => '/assets/images/services/02_services.jpg',
            'overview'     => 'From physical surveillance to digital threat protection, Rynova helps you defend what matters most. We implement CCTV systems, access control, firewalls, endpoint protection, and security policies tailored to your risk profile.',
            'features'     => [
                'CCTV and surveillance system installation',
                'Access control and biometric systems',
                'Firewall configuration and intrusion detection',
                'Endpoint and email security',
                'Security audits and compliance guidance',
            ],
            'deliverables' => [
                'Security risk assessment and recommendations',
                'Hardware and software deployment',
                'Policy documentation and staff awareness training',
                'Incident response planning',
                'Ongoing monitoring and patch management',
            ],
        ],
    ];

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->services as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }

        return null;
    }
}

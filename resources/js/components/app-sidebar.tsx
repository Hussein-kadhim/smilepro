import { Link, usePage } from '@inertiajs/react';
import {
    Bell,
    CalendarClock,
    CalendarDays,
    ClipboardList,
    FileSpreadsheet,
    FolderOpen,
    LayoutGrid,
    ShieldCheck,
    Star,
    Users,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { index as afspraken } from '@/routes/afspraken';
import type { Auth, NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Mijn afspraken',
        href: afspraken(),
        icon: CalendarDays,
    },
    {
        title: 'Agendaoverzicht',
        href: '/agenda',
        icon: CalendarClock,
    },
    {
        title: 'Planningsoverzicht',
        href: '/planning',
        icon: ClipboardList,
    },
    {
        title: 'Dossieroverzicht',
        href: '/dossier',
        icon: FolderOpen,
    },
    {
        title: 'Patiëntenoverzicht',
        href: '/patienten',
        icon: Users,
    },
    {
        title: 'Facturenoverzicht',
        href: '/facturen',
        icon: FileSpreadsheet,
    },
];

// Menu-items per rol (communicatie en privacy, Sprint 1).
const patientNavItems: NavItem[] = [
    { title: 'Meldingen en tips', href: '/meldingen', icon: Bell },
    { title: 'Privacy en rechten', href: '/privacy', icon: ShieldCheck },
];

const medewerkerNavItems: NavItem[] = [
    { title: 'Beoordelingen', href: '/beoordelingen', icon: Star },
];

export function AppSidebar() {
    const { auth } = usePage<{ auth: Auth }>().props;
    const rol = auth?.user?.rol;
    const items = [
        ...mainNavItems,
        ...(rol === 'Patient' ? patientNavItems : []),
        ...(rol && rol !== 'Patient' ? medewerkerNavItems : []),
    ];

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={items} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}

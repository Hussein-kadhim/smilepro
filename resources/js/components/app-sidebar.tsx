import { usePage } from '@inertiajs/react';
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
import type { Auth, NavItem } from '@/types';

const patientNavItems: NavItem[] = [
    { title: 'Dashboard', href: '/dashboard', icon: LayoutGrid },
    { title: 'Mijn afspraken', href: '/mijn-afspraken', icon: CalendarDays },
    { title: 'Meldingen en tips', href: '/meldingen', icon: Bell },
    { title: 'Privacy en rechten', href: '/privacy', icon: ShieldCheck },
];

const medewerkerNavItems: NavItem[] = [
    { title: 'Dashboard', href: '/dashboard', icon: LayoutGrid },
    { title: 'Agendaoverzicht', href: '/agenda', icon: CalendarClock },
    { title: 'Planningsoverzicht', href: '/planning', icon: ClipboardList },
    { title: 'Dossieroverzicht', href: '/dossier', icon: FolderOpen },
    { title: 'Patiëntenoverzicht', href: '/patienten', icon: Users },
    { title: 'Facturenoverzicht', href: '/facturen', icon: FileSpreadsheet },
    { title: 'Beoordelingen', href: '/beoordelingen', icon: Star },
];

export function AppSidebar() {
    const { auth } = usePage<{ auth: Auth }>().props;
    const rol = auth?.user?.rol;
    const items = rol === 'Patient' ? patientNavItems : medewerkerNavItems;

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <a href="/dashboard">
                                <AppLogo />
                            </a>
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

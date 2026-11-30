import { Link } from '@inertiajs/react';
import { CalendarClock, CalendarDays, ClipboardList, FileSpreadsheet, FolderOpen, LayoutGrid, Users } from 'lucide-react';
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
import type { NavItem } from '@/types';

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

export function AppSidebar() {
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
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}

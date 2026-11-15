<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BriefcaseBusiness,
    GalleryVerticalEnd,
    LayoutDashboard,
    ListChecks,
    Settings2,
    Workflow,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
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
import { index as dynamicStudio } from '@/routes/dynamic';
import { index as gigs } from '@/routes/gigs';
import { index as jobs } from '@/routes/jobs';
import { index as lists } from '@/routes/lists';
import { edit as sproutGigsSettings } from '@/routes/sproutgigs';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutDashboard,
    },
    { title: 'Jobs', href: jobs(), icon: BriefcaseBusiness },
    { title: 'Task & Worker Lists', href: lists(), icon: ListChecks },
    { title: 'Dynamic Studio', href: dynamicStudio(), icon: Workflow },
    { title: 'Gigs Explorer', href: gigs(), icon: GalleryVerticalEnd },
    {
        title: 'SproutGigs Settings',
        href: sproutGigsSettings(),
        icon: Settings2,
    },
];

const footerNavItems: NavItem[] = [];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>

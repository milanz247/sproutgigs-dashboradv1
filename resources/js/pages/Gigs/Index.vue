<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
interface Gig {
    id: string;
    title: string;
    price: number;
    cover_image?: string;
    seller_nickname: string;
    seller_gigs_total: number;
    seller_rating_total: number;
    url: string;
    active_orders?: number;
    badge?: string;
    sproutgigs_pick?: boolean;
}
defineProps<{
    categories: unknown[];
    gigs: { gigs: Gig[]; next_page: boolean };
}>();
defineOptions({ layout: { breadcrumbs: [{ title: 'Gigs', href: '/gigs' }] } });
</script>
<template>
    <Head title="Gigs explorer" />
    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Gigs explorer</h1>
            <p class="text-muted-foreground">
                Official read-only gig search with seller workload and
                reputation signals.
            </p>
        </div>
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <a
                v-for="gig in gigs.gigs"
                :key="gig.id"
                :href="gig.url"
                target="_blank"
                rel="noopener"
                class="overflow-hidden rounded-lg border transition hover:border-primary"
                ><img
                    v-if="gig.cover_image"
                    :src="gig.cover_image"
                    class="aspect-video w-full object-cover"
                />
                <div class="grid gap-2 p-4">
                    <h2 class="font-semibold">{{ gig.title }}</h2>
                    <p class="text-sm text-muted-foreground">
                        {{ gig.seller_nickname }} · ★
                        {{ gig.seller_rating_total }} ·
                        {{ gig.seller_gigs_total }} orders
                    </p>
                    <strong>${{ gig.price }}</strong>
                </div></a
            >
        </div>
    </div>
</template>

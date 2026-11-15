<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { edit as credentials } from '@/routes/sproutgigs';
import { index as jobsIndex } from '@/routes/jobs';
interface Props {
    connected: boolean;
    balances?: { spendable: string; earned: string };
    jobs?: { jobs: unknown[] };
    unrated?: { jobs: Array<{ unrated_tasks: number }> };
    events: Array<{ id: number; event_type: string; created_at: string }>;
}
defineProps<Props>();
defineOptions({
    layout: { breadcrumbs: [{ title: 'Dashboard', href: '/dashboard' }] },
});
</script>
<template>
    <Head title="SproutOps Dashboard" />
    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">SproutOps command center</h1>
            <p class="text-muted-foreground">
                Balances, campaigns, ratings, and webhook activity in one place.
            </p>
        </div>
        <div
            v-if="!connected"
            class="rounded-lg border border-amber-500/40 bg-amber-500/10 p-4"
        >
            Connect your SproutGigs account in
            <Link class="underline" :href="credentials()">settings</Link>.
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            <Card
                ><CardHeader><CardTitle>Spendable</CardTitle></CardHeader
                ><CardContent class="text-3xl font-semibold"
                    >${{ balances?.spendable ?? '—' }}</CardContent
                ></Card
            ><Card
                ><CardHeader><CardTitle>Earned</CardTitle></CardHeader
                ><CardContent class="text-3xl font-semibold"
                    >${{ balances?.earned ?? '—' }}</CardContent
                ></Card
            ><Card
                ><CardHeader><CardTitle>Unrated tasks</CardTitle></CardHeader
                ><CardContent class="text-3xl font-semibold">{{
                    unrated?.jobs.reduce(
                        (sum, job) => sum + job.unrated_tasks,
                        0,
                    ) ?? 0
                }}</CardContent></Card
            >
        </div>
        <Card
            ><CardHeader class="flex-row items-center justify-between"
                ><CardTitle>Active jobs</CardTitle
                ><Link :href="jobsIndex()" class="text-sm underline"
                    >Manage jobs</Link
                ></CardHeader
            ><CardContent
                >{{ jobs?.jobs.length ?? 0 }} running campaigns</CardContent
            ></Card
        ><Card
            ><CardHeader
                ><CardTitle>Recent webhook events</CardTitle></CardHeader
            ><CardContent class="grid gap-2"
                ><div
                    v-for="event in events"
                    :key="event.id"
                    class="flex justify-between border-b py-2 text-sm"
                >
                    <span>{{ event.event_type }}</span
                    ><span class="text-muted-foreground">{{
                        event.created_at
                    }}</span>
                </div>
                <p v-if="!events.length" class="text-muted-foreground">
                    No events received yet.
                </p></CardContent
            ></Card
        >
    </div>
</template>

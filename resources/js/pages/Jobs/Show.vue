<script setup lang="ts">
import { Head, router, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { action } from '@/routes/jobs';
import { index as tasks } from '@/routes/jobs/tasks';
interface Job {
    id: string;
    title: string;
    status: string;
    task_value: number;
    tasks_done: number;
    num_tasks: number;
    unrated_tasks: number;
    speed: number;
    ttr: number;
}
defineProps<{
    job: Job;
    analytics: { all_time: Record<string, number>; periods: unknown[] };
    feature: { featured: boolean; feature: Record<string, unknown> | null };
}>();
defineOptions({ layout: { breadcrumbs: [{ title: 'Job', href: '/jobs' }] } });
const run = (job: string, name: string) =>
    router.post(action({ job, action: name }).url);
</script>
<template>
    <Head :title="job.title" />
    <div class="flex flex-col gap-6 p-4">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-2xl font-semibold">{{ job.title }}</h1>
                    <Badge variant="outline">{{ job.status }}</Badge>
                </div>
                <p class="text-muted-foreground">
                    {{ job.tasks_done }} / {{ job.num_tasks }} tasks · ${{
                        job.task_value
                    }}
                    each
                </p>
            </div>
            <Button as-child variant="outline"
                ><Link :href="tasks(job.id)"
                    >Review {{ job.unrated_tasks }} tasks</Link
                ></Button
            >
        </div>
        <div class="flex flex-wrap gap-2">
            <Button size="sm" @click="run(job.id, 'job-pause')">Pause</Button
            ><Button size="sm" @click="run(job.id, 'job-resume')">Resume</Button
            ><Button
                size="sm"
                variant="destructive"
                @click="run(job.id, 'job-stop')"
                >Stop</Button
            ><Button
                size="sm"
                variant="outline"
                @click="run(job.id, 'job-restart')"
                >Restart</Button
            >
        </div>
        <div class="grid gap-4 md:grid-cols-4">
            <div
                v-for="(value, key) in analytics.all_time"
                :key="key"
                class="rounded-lg border p-4"
            >
                <p class="text-xs text-muted-foreground uppercase">{{ key }}</p>
                <p class="text-2xl font-semibold">{{ value }}</p>
            </div>
        </div>
        <div class="rounded-lg border p-4">
            <h2 class="font-semibold">Feature bid optimizer</h2>
            <p class="text-sm text-muted-foreground">
                {{
                    feature.featured
                        ? 'Featured campaign active'
                        : 'Not currently featured'
                }}<span v-if="feature.feature?.paused">
                    · On hold while SproutGigs paused the job</span
                >
            </p>
        </div>
    </div>
</template>

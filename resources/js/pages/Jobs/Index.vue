<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { create, show } from '@/routes/jobs';
interface Job {
    id: string;
    title: string;
    status: string;
    task_value: number;
    tasks_done: number;
    num_tasks: number;
    unrated_tasks: number;
}
defineProps<{ jobs: { jobs: Job[] } }>();
defineOptions({ layout: { breadcrumbs: [{ title: 'Jobs', href: '/jobs' }] } });
</script>
<template>
    <Head title="Jobs" />
    <div class="flex flex-col gap-4 p-4">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Jobs</h1>
                <p class="text-muted-foreground">
                    Live SproutGigs campaigns and rating workload.
                </p>
            </div>
            <Button as-child><Link :href="create()">Create job</Link></Button>
        </div>
        <div class="overflow-x-auto rounded-lg border">
            <table class="w-full text-sm">
                <thead class="bg-muted/50 text-left">
                    <tr>
                        <th class="p-3">Job</th>
                        <th>Status</th>
                        <th>Progress</th>
                        <th>Value</th>
                        <th>Unrated</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="job in jobs.jobs" :key="job.id" class="border-t">
                        <td class="p-3">
                            <Link
                                class="font-medium hover:underline"
                                :href="show(job.id)"
                                >{{ job.title }}</Link
                            >
                        </td>
                        <td>
                            <Badge variant="outline">{{ job.status }}</Badge>
                        </td>
                        <td>{{ job.tasks_done }} / {{ job.num_tasks }}</td>
                        <td>${{ job.task_value }}</td>
                        <td>{{ job.unrated_tasks }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

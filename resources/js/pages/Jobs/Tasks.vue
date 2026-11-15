<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Badge } from '@/components/ui/badge';
interface Task {
    id: string;
    worker_id: string;
    status?: string;
    revision_number: number;
    proofs: Array<Record<string, string>>;
    previous_proofs?: unknown[];
}
defineProps<{
    jobId: string;
    unrated: { tasks: Task[] };
    rated: { tasks: Task[] };
}>();
defineOptions({
    layout: { breadcrumbs: [{ title: 'Task review', href: '/jobs' }] },
});
</script>
<template>
    <Head title="Task review" />
    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Task review workspace</h1>
            <p class="text-muted-foreground">
                Review proofs, revisions, archived screenshots, and duplicate
                signals before bulk rating.
            </p>
        </div>
        <section class="grid gap-3">
            <h2 class="font-semibold">Unrated ({{ unrated.tasks.length }})</h2>
            <article
                v-for="task in unrated.tasks"
                :key="task.id"
                class="rounded-lg border p-4"
            >
                <div class="flex justify-between">
                    <strong>{{ task.id }}</strong
                    ><span class="text-muted-foreground"
                        >Worker {{ task.worker_id }}</span
                    >
                </div>
                <pre class="mt-3 overflow-auto rounded bg-muted p-3 text-xs">{{
                    task.proofs
                }}</pre>
            </article>
        </section>
        <section class="grid gap-3">
            <h2 class="font-semibold">Rated</h2>
            <article
                v-for="task in rated.tasks"
                :key="task.id"
                class="flex items-center justify-between rounded-lg border p-4"
            >
                <span>{{ task.id }}</span
                ><Badge>{{ task.status }}</Badge>
            </article>
        </section>
    </div>
</template>

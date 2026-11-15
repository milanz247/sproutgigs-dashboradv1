<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import SproutGigsJobController from '@/actions/App/Http/Controllers/SproutGigsJobController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
defineProps<{
    categories: Array<{ id: string; category: string; subcategory: string }>;
    zones: Array<{ id: string; zone: string }>;
    lists: Array<{ id: number; name: string }>;
}>();
defineOptions({
    layout: { breadcrumbs: [{ title: 'Create job', href: '/jobs/create' }] },
});
</script>
<template>
    <Head title="Create job" />
    <div class="mx-auto flex max-w-4xl flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Job builder</h1>
            <p class="text-muted-foreground">
                Classic, Express (01xx), and list-targeted campaigns. Use test
                mode first for an exact cost preview.
            </p>
        </div>
        <Form
            v-bind="SproutGigsJobController.store.form()"
            class="grid gap-5 md:grid-cols-2"
            v-slot="{ errors, processing }"
            ><div class="grid gap-2 md:col-span-2">
                <Label>Title</Label><Input name="title" /><span
                    class="text-sm text-destructive"
                    >{{ errors.title }}</span
                >
            </div>
            <div class="grid gap-2">
                <Label>Category</Label
                ><select
                    name="category_id"
                    class="h-9 rounded-md border bg-transparent px-3"
                >
                    <option
                        v-for="category in categories"
                        :key="category.id"
                        :value="category.id"
                    >
                        {{ category.id }} — {{ category.category }} /
                        {{ category.subcategory }}
                    </option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Zone</Label
                ><select
                    name="zone_id"
                    class="h-9 rounded-md border bg-transparent px-3"
                >
                    <option
                        v-for="zone in zones"
                        :key="zone.id"
                        :value="zone.id"
                    >
                        {{ zone.zone }}
                    </option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Positions</Label
                ><Input name="num_tasks" type="number" default-value="10" />
            </div>
            <div class="grid gap-2">
                <Label>Task value</Label
                ><Input name="task_value" type="number" step="0.001" />
                <p class="text-xs text-muted-foreground">$2+ is a Power Job.</p>
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label>Instructions</Label
                ><textarea
                    name="instructions[0]"
                    class="min-h-28 rounded-md border bg-transparent p-3"
                />
            </div>
            <input type="hidden" name="proofs[0][type]" value="text" />
            <div class="grid gap-2 md:col-span-2">
                <Label>Required proof</Label
                ><Input name="proofs[0][description]" />
            </div>
            <label class="flex items-center gap-2"
                ><input name="test" type="checkbox" value="1" checked />
                Estimate only</label
            ><Button class="md:col-span-2" :disabled="processing"
                >Validate / create</Button
            ></Form
        >
    </div>
</template>

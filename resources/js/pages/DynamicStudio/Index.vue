<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import DynamicEndpointController from '@/actions/App/Http/Controllers/DynamicEndpointController';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
defineProps<{
    endpoints: Array<{
        id: number;
        uuid: string;
        name: string;
        pool_items_count: number;
        active: boolean;
    }>;
}>();
defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dynamic studio', href: '/dynamic-studio' }],
    },
});
</script>
<template>
    <Head title="Dynamic endpoint studio" />
    <div class="flex flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Dynamic endpoint studio</h1>
            <p class="text-muted-foreground">
                Build live task instructions, rotating pools, and optional V /
                V+R PCODEs. Test calls never consume pool items.
            </p>
        </div>
        <Form
            v-bind="DynamicEndpointController.store.form()"
            class="grid max-w-2xl gap-4"
            ><div class="grid gap-2">
                <Label>Name</Label><Input name="name" />
            </div>
            <div class="grid gap-2">
                <Label>Instruction step</Label
                ><Input name="steps[0]" placeholder="Visit {{POOL_ITEM}}" />
            </div>
            <div class="grid gap-2">
                <Label>PCODE secret (optional)</Label
                ><Input name="pcode_secret" type="password" />
            </div>
            <Button>Create endpoint</Button></Form
        >
        <div class="grid gap-3 md:grid-cols-2">
            <div
                v-for="endpoint in endpoints"
                :key="endpoint.id"
                class="rounded-lg border p-4"
            >
                <h2 class="font-semibold">{{ endpoint.name }}</h2>
                <code class="text-xs">/api/dynamic/{{ endpoint.uuid }}</code>
                <p class="text-sm text-muted-foreground">
                    {{ endpoint.pool_items_count }} pool items
                </p>
            </div>
        </div>
    </div>
</template>

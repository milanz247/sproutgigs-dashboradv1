<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import SproutGigsController from '@/actions/App/Http/Controllers/Settings/SproutGigsController';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
defineProps<{
    credential: {
        sg_user_id: string;
        status: string;
        last_verified_at: string | null;
        telegram_chat_id: string | null;
    } | null;
    webhookUrl: string | null;
}>();
defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'SproutGigs settings', href: '/settings/sproutgigs' },
        ],
    },
});
</script>
<template>
    <Head title="SproutGigs settings" />
    <div class="mx-auto flex max-w-3xl flex-col gap-6 p-4">
        <div>
            <h1 class="text-2xl font-semibold">SproutGigs connection</h1>
            <p class="text-muted-foreground">
                Secrets are encrypted at rest and are never returned to the
                browser.
            </p>
        </div>
        <div
            class="rounded-lg border border-amber-500/40 bg-amber-500/10 p-4 text-sm"
        >
            <strong>Important:</strong> regenerating API_SECRET in SproutGigs
            invalidates the previous secret immediately with no grace period.
        </div>
        <Form
            v-bind="SproutGigsController.update.form()"
            class="grid gap-4"
            v-slot="{ errors, processing }"
            ><div class="grid gap-2">
                <Label for="sg_user_id">SproutGigs user ID</Label
                ><Input
                    id="sg_user_id"
                    name="sg_user_id"
                    :default-value="credential?.sg_user_id"
                /><InputError :message="errors.sg_user_id" />
            </div>
            <div class="grid gap-2">
                <Label for="sg_api_secret">API secret</Label
                ><Input
                    id="sg_api_secret"
                    name="sg_api_secret"
                    type="password"
                    autocomplete="new-password"
                /><InputError :message="errors.sg_api_secret" />
            </div>
            <div class="grid gap-2">
                <Label>Telegram bot token</Label
                ><Input name="telegram_bot_token" type="password" />
            </div>
            <div class="grid gap-2">
                <Label>Telegram chat ID</Label
                ><Input
                    name="telegram_chat_id"
                    :default-value="credential?.telegram_chat_id ?? ''"
                />
            </div>
            <Button :disabled="processing"
                >Save and test connection</Button
            ></Form
        >
        <div v-if="webhookUrl" class="grid gap-3 rounded-lg border p-4">
            <h2 class="font-semibold">Webhook</h2>
            <code class="rounded bg-muted p-2 text-xs break-all">{{
                webhookUrl
            }}</code>
            <div class="flex gap-2">
                <Button
                    variant="outline"
                    @click="
                        router.post(SproutGigsController.webhook().url, {
                            confirm_overwrite: true,
                        })
                    "
                    >Configure / overwrite</Button
                ><Button
                    variant="destructive"
                    @click="
                        router.post(
                            SproutGigsController.rotateWebhookSecret().url,
                        )
                    "
                    >Rotate secret</Button
                >
            </div>
        </div>
    </div>
</template>

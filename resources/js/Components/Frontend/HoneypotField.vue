<script setup>
/**
 * Spam trap for public forms. Real visitors never see or reach this field
 * (off-screen, out of the tab order, hidden from screen readers); bots that
 * fill every input do, and the server (RejectHoneypot) then drops the request.
 * Add `website: ''` to the form and bind it with v-model.
 */
const value = defineModel({ type: String, default: '' });
</script>

<template>
    <div
        class="absolute top-0 left-[-9999px] h-px w-px overflow-hidden"
        aria-hidden="true"
    >
        <label>
            Leave this field empty
            <input
                v-model="value"
                type="text"
                name="website"
                tabindex="-1"
                autocomplete="off"
            />
        </label>
    </div>
</template>

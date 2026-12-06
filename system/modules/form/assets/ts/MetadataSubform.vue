<script setup>
    import { defineProps, ref } from 'vue'
    const props = defineProps(['defaultValue', 'forms'])

    const saved = (props.defaultValue ?? []).find(x => x.meta_key === "associated_form");
    const associated_form = ref(saved ? String(saved.meta_value) : "");
</script>
<template>
    <div class="vue-metadata-subform__container">
        <label class="form-label" for="vue-metadata-subform__associated-form">Subform</label>
        <select class="form-select" id="vue-metadata-subform__associated-form" name="associated_form" v-model="associated_form">
            <option value="">-- Select --</option>
            <option v-for="form in props.forms" :value="String(form.id)" v-html="form.title"></option>
        </select>
    </div>
</template>

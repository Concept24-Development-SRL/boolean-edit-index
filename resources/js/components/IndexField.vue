<template>
        <checkbox
                class="py-2"
                :id="field.attribute"
                :name="field.name"
                :checked="checked"
                v-model="value"
                @input="toggle"
        />
</template>

<script>
export default {
    props: ['resourceName', 'field'],

    methods: {
        /*
         * Set the initial, internal value for the field.
         */
        setInitialValue() {
            this.value = this.field.value || false
        },

        toggle() {
            this.field.value = !this.field.value

            Nova.request().post('/concept24/boolean-edit-index/update',{
                'object':this.field.object,
                'id': this.field.objID,
                'field': this.field.field,
                'value': this.field.value,
                'fieldName':this.field.name,
            })
            .then(data=>{
                if (data.data.success)
                    this.$toasted.show(data.data.message, { type: 'success' })
                else
                    this.$toasted.show(data.data.message, { type: 'error' })
            });
        },
    },

    computed: {
        checked() {
            return Boolean(this.field.value)
        },
    },
}
</script>

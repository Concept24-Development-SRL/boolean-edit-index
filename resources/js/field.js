Nova.booting((Vue, router, store) => {
    Vue.component('index-boolean-edit-index', require('./components/IndexField'))
    Vue.component('detail-boolean-edit-index', require('./components/DetailField'))
    Vue.component('form-boolean-edit-index', require('./components/FormField'))
})

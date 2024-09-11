
import IndexField from './components/IndexField'
import DetailField from './components/DetailField'
import FormField from './components/FormField'

Nova.booting((app, store) => {
    app.component('index-boolean-edit-index', IndexField)
    app.component('detail-boolean-edit-index', DetailField)
    app.component('form-boolean-edit-index', FormField)
})


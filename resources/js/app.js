import './bootstrap';
import 'bootstrap/dist/css/bootstrap.min.css';
import { createApp } from 'vue'
import PacientesTable from './components/PacientesTable.vue'

const el = document.getElementById('pacientes-vue-table')

if (el) {
    createApp(PacientesTable).mount(el)
}
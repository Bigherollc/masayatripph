import "./bootstrap"
import Alpine from "alpinejs"

// Vue
import { createApp } from "vue/dist/vue.esm-bundler"
import Visa from "./App/pages/Visa/index.vue"

// window.Alpine = Alpine
// Alpine.start()

const app = createApp({})

app.component("visa-component", Visa)
app.mount("#app")

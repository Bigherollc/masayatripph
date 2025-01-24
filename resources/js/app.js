import "./bootstrap"
import Alpine from "alpinejs"

// Vue
import { createApp } from "vue"
import App from "./App/index.vue"

window.Alpine = Alpine
Alpine.start()

const app = createApp(App)
app.mount("#app")

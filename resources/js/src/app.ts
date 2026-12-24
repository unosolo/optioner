import { createApp } from 'vue'
import App from './app.vue'
import router from '@/app/router'
import '@/app/router/guards'
import '../../css/app.css'

createApp(App)
  .use(router)
  .mount('#app')

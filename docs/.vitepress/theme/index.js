import DefaultTheme from 'vitepress/theme'
import 'layui/dist/css/layui.css'
import './custom.css'
import Layout from './Layout.vue'

export default {
  extends: DefaultTheme,
  Layout,
}

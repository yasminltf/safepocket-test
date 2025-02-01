import { createI18n } from 'vue-i18n';
import en from './lang/en';
import et from './lang/et';
import ru from './lang/ru';

const i18n = createI18n({
    legacy: false,
    globalInjection: true,
    locale: localStorage.getItem('locale') || 'en',
    fallbackLocale: 'en',
    messages: {
        en,
        et,
        ru
    }
});

export default i18n; 
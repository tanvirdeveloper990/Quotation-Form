import { createApp } from 'vue';
import QuotationForm from './components/QuotationForm.vue';

const el = document.getElementById('quotation-app');

if (el) {
    createApp(QuotationForm, {
        quotation: el.dataset.quotation ? JSON.parse(el.dataset.quotation) : null,
        nextNo: el.dataset.nextNo || '',
        storeUrl: el.dataset.storeUrl,
        updateUrl: el.dataset.updateUrl || '',
        cancelUrl: el.dataset.cancelUrl,
        csrfToken: el.dataset.csrf,
    }).mount(el);
}
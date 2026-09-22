<template>
  <form @submit.prevent="submit">

    <!-- Client info (shown first, matching the PDF's layout) -->
    <h6 class="section-label"><i class="fas fa-user-tie mr-1"></i> Bill To</h6>
    <div class="row">
      <div class="form-group col-lg-6">
        <label>Client Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" v-model="form.client_name" required>
        <span class="invalid-feedback" v-if="errors.client_name">{{ errors.client_name[0] }}</span>
      </div>
      <div class="form-group col-lg-6">
        <label>Address</label>
        <input type="text" class="form-control" v-model="form.client_address">
      </div>
      <div class="form-group col-lg-3">
        <label>Kind Attn</label>
        <input type="text" class="form-control" v-model="form.client_attn">
      </div>
      <div class="form-group col-lg-3">
        <label>Designation</label>
        <input type="text" class="form-control" v-model="form.client_designation">
      </div>
      <div class="form-group col-lg-3">
        <label>Phone</label>
        <input type="text" class="form-control" v-model="form.client_phone">
      </div>
      <div class="form-group col-lg-3">
        <label>Email</label>
        <input type="email" class="form-control" v-model="form.client_email">
      </div>
      <div class="form-group col-lg-12">
        <label>Site Address</label>
        <input type="text" class="form-control" v-model="form.site_address">
      </div>
    </div>

    <hr>

    <!-- Project meta -->
    <h6 class="section-label"><i class="fas fa-info-circle mr-1"></i> Project Details</h6>
    <div class="row">
      <!-- Project Type -->
      <div class="form-group col-lg-4">
        <label>Project Type <span class="text-danger">*</span></label>
        <div class="type-toggle">
          <label v-for="opt in typeOptions" :key="opt.value" class="type-option" :class="{ active: form.type === opt.value }">
            <input type="radio" name="type" :value="opt.value" v-model="form.type">
            {{ opt.label }}
          </label>
        </div>
      </div>
      <div class="form-group col-lg-4">
        <label>{{ noLabel }} <span class="text-danger">*</span></label>
        <input type="text" class="form-control" v-model="form.quotation_no" required>
        <span class="invalid-feedback" v-if="errors.quotation_no">{{ errors.quotation_no[0] }}</span>
      </div>
      <div class="form-group col-lg-4">
        <label>Date <span class="text-danger">*</span></label>
        <input type="date" class="form-control" v-model="form.quotation_date" required>
        <span class="invalid-feedback" v-if="errors.quotation_date">{{ errors.quotation_date[0] }}</span>
      </div>
      <div class="form-group col-lg-12">
        <label>Subject</label>
        <input type="text" class="form-control" placeholder="e.g. Offer for Diesel Generator Service" v-model="form.subject">
      </div>
      <div class="form-group col-lg-12">
        <label>Intro Note <span class="text-black-50">(Optional)</span></label>
        <textarea class="form-control" rows="3" v-model="form.intro_note"
          placeholder="e.g. Thanks for your interest in our company. As per your requirement we would like to offer you our best price along with technical specification for your kind consideration."></textarea>
        <small class="text-black-50 d-block mt-1">
          Eita PDF-e "Dear Sir," line-er nichey dekhabe. Khali rakhle "Dear Sir," line-shoho puro greeting-i PDF-e dekhabe na.
        </small>
      </div>
    </div>

    <hr>

    <!-- Items -->
    <h6 class="section-label"><i class="fas fa-list mr-1"></i> Items</h6>
    <div class="table-responsive">
      <table class="table table-bordered items-table">
        <thead>
          <tr>
            <th style="width:48px;">SL</th>
            <th>Description</th>
            <th style="width:90px;">Qty</th>
            <th style="width:90px;">Unit</th>
            <th style="width:150px;">Unit Price</th>
            <th style="width:150px;">Total Price</th>
            <th style="width:48px;"></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in form.items" :key="index">
            <td class="text-center align-middle">{{ index + 1 }}</td>
            <td>
              <input type="text" class="form-control" v-model="item.description" placeholder="Item description" required>
            </td>
            <td>
              <input type="number" min="0" step="0.01" class="form-control text-right" v-model.number="item.qty" required>
            </td>
            <td>
              <input type="text" class="form-control" v-model="item.unit" placeholder="Pcs">
            </td>
            <td>
              <input type="number" min="0" step="0.01" class="form-control text-right" v-model.number="item.unit_price" required>
            </td>
            <td class="text-right align-middle font-weight-bold">
              {{ formatMoney(item.qty * item.unit_price) }}
            </td>
            <td class="text-center align-middle">
              <button type="button" class="btn-remove-row" @click="removeItem(index)" :disabled="form.items.length === 1" title="Remove">
                <i class="fa fa-times"></i>
              </button>
            </td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="5" class="text-right font-weight-bold">Grand Total</td>
            <td class="text-right font-weight-bold grand-total-cell">{{ formatMoney(grandTotal) }}</td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <button type="button" class="btn-add-row" @click="addItem">
      <i class="fa fa-plus mr-1"></i> Add Item
    </button>

    <hr>

    <!-- Terms -->
    <h6 class="section-label"><i class="fas fa-file-contract mr-1"></i> Terms &amp; Conditions</h6>
    <div class="row">
      <div class="form-group col-lg-4">
        <label>Validity</label>
        <input type="text" class="form-control" placeholder="e.g. 01 (One) Month from the date of this offer" v-model="form.terms_validity">
      </div>
      <div class="form-group col-lg-4">
        <label>Delivery</label>
        <input type="text" class="form-control" placeholder="e.g. Within 7 working days after confirmed work order" v-model="form.terms_delivery">
      </div>
      <div class="form-group col-lg-4">
        <label>Payment</label>
        <input type="text" class="form-control" placeholder="e.g. 100% advance as Cash/PO/DD along with work order" v-model="form.terms_payment">
      </div>
      <div class="form-group col-lg-12">
        <label>Closing Note <span class="text-black-50">(Optional)</span></label>
        <textarea class="form-control" rows="2" v-model="form.closing_note"
          placeholder="e.g. For any further query, please feel free to Contact us.&#10;Thanking you,"></textarea>
        <small class="text-black-50 d-block mt-1">
          Eita PDF-er sesh-e dekhabe. Khali rakhle ei closing line-ta PDF-e dekhabe na.
        </small>
      </div>
    </div>

    <div class="settings-save-bar">
      <a :href="cancelUrl" class="btn btn-rn-back mr-2">Cancel</a>
      <button type="submit" class="btn-rn-save" :disabled="saving">
        <i class="fa fa-save mr-1"></i> {{ saving ? 'Saving...' : 'Save Project' }}
      </button>
    </div>
  </form>
</template>

<script>
export default {
  name: 'QuotationForm',
  props: {
    quotation: { type: Object, default: null },
    nextNo: { type: String, default: '' },
    storeUrl: { type: String, required: true },
    updateUrl: { type: String, default: '' },
    cancelUrl: { type: String, required: true },
    csrfToken: { type: String, required: true },
  },
  data() {
    return {
      saving: false,
      errors: {},
      typeOptions: [
        { value: 'quotation', label: 'Quotation' },
        { value: 'invoice', label: 'Invoice' },
        { value: 'delivery_challan', label: 'Delivery Challan' },
      ],
      form: {
        type: this.quotation?.type ?? 'quotation',
        quotation_no: this.quotation?.quotation_no ?? this.nextNo,
        quotation_date: this.quotation?.quotation_date?.substring(0, 10) ?? new Date().toISOString().substring(0, 10),
        client_name: this.quotation?.client_name ?? '',
        client_address: this.quotation?.client_address ?? '',
        client_attn: this.quotation?.client_attn ?? '',
        client_designation: this.quotation?.client_designation ?? '',
        client_phone: this.quotation?.client_phone ?? '',
        client_email: this.quotation?.client_email ?? '',
        subject: this.quotation?.subject ?? '',
        intro_note: this.quotation?.intro_note ?? '',
        closing_note: this.quotation?.closing_note ?? 'For any further query, please feel free to Contact us.\nThanking you,',
        site_address: this.quotation?.site_address ?? '',
        terms_validity: this.quotation?.terms_validity ?? '01 (One) Month from the date of this offer.',
        terms_delivery: this.quotation?.terms_delivery ?? 'Within 7 working days after confirmed work order.',
        terms_payment: this.quotation?.terms_payment ?? '100% advance as Cash/PO/DD along with work order.',
        items: this.quotation?.items?.length
          ? this.quotation.items.map(i => ({ description: i.description, qty: Number(i.qty), unit: i.unit ?? 'Pcs', unit_price: Number(i.unit_price) }))
          : [{ description: '', qty: 1, unit: 'Pcs', unit_price: 0 }],
      },
    };
  },
  computed: {
    grandTotal() {
      return this.form.items.reduce((sum, item) => sum + (Number(item.qty) || 0) * (Number(item.unit_price) || 0), 0);
    },
    noLabel() {
      const found = this.typeOptions.find(opt => opt.value === this.form.type);
      return (found ? found.label : 'Quotation') + ' No';
    },
  },
  methods: {
    addItem() {
      this.form.items.push({ description: '', qty: 1, unit: 'Pcs', unit_price: 0 });
    },
    removeItem(index) {
      if (this.form.items.length > 1) {
        this.form.items.splice(index, 1);
      }
    },
    formatMoney(value) {
      return Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
    async submit() {
      this.saving = true;
      this.errors = {};

      const url = this.quotation ? this.updateUrl : this.storeUrl;
      const method = this.quotation ? 'PUT' : 'POST';

      try {
        const response = await fetch(url, {
          method,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': this.csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: JSON.stringify(this.form),
        });

        if (response.status === 422) {
          const data = await response.json();
          this.errors = data.errors || {};
          this.saving = false;
          return;
        }

        if (response.redirected) {
          window.location.href = response.url;
          return;
        }

        if (response.ok) {
          window.location.href = this.cancelUrl;
        } else {
          alert('Something went wrong. Please try again.');
        }
      } catch (e) {
        console.error(e);
        alert('Network error. Please try again.');
      } finally {
        this.saving = false;
      }
    },
  },
};
</script>

<style scoped>
.section-label {
  color: var(--rn-teal-900, #0a4147);
  font-weight: 700;
  margin-bottom: 14px;
}

.items-table th {
  background: var(--rn-teal-900, #0a4147);
  color: #fff;
  font-size: .82rem;
  text-transform: uppercase;
  letter-spacing: .03em;
  vertical-align: middle;
}

.items-table td {
  vertical-align: middle;
}

.grand-total-cell {
  color: var(--rn-coral-600, #c2453f);
  font-size: 1.05rem;
}

.btn-add-row {
  background: var(--rn-teal-50, #eaf6f5);
  border: 1.5px dashed var(--rn-teal-400, #4fb3ac);
  color: var(--rn-teal-700, #0f6d74);
  border-radius: 9px;
  padding: 8px 18px;
  font-weight: 600;
  transition: background .18s ease, transform .18s ease;
}

.btn-add-row:hover {
  background: var(--rn-teal-100, #d3ece9);
  transform: translateY(-1px);
}

.btn-remove-row {
  width: 32px;
  height: 32px;
  border-radius: 8px;
  border: none;
  background: rgba(225, 85, 79, .12);
  color: var(--rn-coral-600, #c2453f);
  transition: background .15s ease;
}

.btn-remove-row:hover:not(:disabled) {
  background: var(--rn-coral-500, #e1554f);
  color: #fff;
}

.btn-remove-row:disabled {
  opacity: .35;
  cursor: not-allowed;
}

.type-toggle {
  display: flex;
  gap: 6px;
}

.type-option {
  flex: 1;
  text-align: center;
  padding: 9px 6px;
  border: 1.5px solid #DCEBEA;
  border-radius: 9px;
  background: var(--rn-mint-50, #eaf6f5);
  font-size: .85rem;
  font-weight: 600;
  color: var(--rn-ink-900, #1A1D29);
  cursor: pointer;
  transition: background .15s ease, border-color .15s ease, color .15s ease;
  margin-bottom: 0;
  position: relative;
}

.type-option input {
  position: absolute;
  opacity: 0;
  width: 0;
  height: 0;
}

.type-option.active {
  background: var(--rn-teal-600, #14808A);
  border-color: var(--rn-teal-600, #14808A);
  color: #fff;
}
</style>
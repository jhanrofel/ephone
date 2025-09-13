import axios from 'axios';
import showSnackbar from './utils/snackbar';
import formatCurrency from './utils/formatCurrency';
import clearInputErrorsOnChange from './utils/clearInputError';

window.showSnackbar = showSnackbar;

document.addEventListener('DOMContentLoaded', function () {
  const company = document.getElementById('company');
  const branch = document.getElementById('branch');
  const controlNo = document.getElementById('control_no');
  const invoiceNo = document.getElementById('invoice_no');
  const invoiceDate = document.getElementById('invoice_date');
  const customerIdField = document.getElementById('customer_id');
  const customerNameField = document.getElementById('customer_name');
  const customerAddressField = document.getElementById('customer_address');
  const mop = document.getElementById('mop');
  const itemInput = document.getElementById('item_code');
  const qtyInput = document.getElementById('item_qty');
  const itemList = document.getElementById('list_item');
  const totalAmount = document.getElementById('total_amount');
  const clearBtn = document.getElementById('clear_btn');
  const saveBtn = document.getElementById('save_btn');
  const updateBtn = document.getElementById('update_btn');
  const cnPrevBtn = document.getElementById('cn_prev');
  const cnNextBtn = document.getElementById('cn_next');
  const salesOrderForm = document.getElementById('sales-order-form');
  const itemsJsonField = document.getElementById('items_json');
  const oldItems = itemsJsonField.value ? JSON.parse(itemsJsonField.value) : [];
  const today = new Date();
  const formattedToday = today.toISOString().split('T')[0];

  let validCcMop = false;
  const ccTerminal = document.getElementById('cc_terminal');
  const ccBank = document.getElementById('cc_bank');
  const ccTerm = document.getElementById('cc_term');
  const bankRate = document.getElementById('bank_rate');
  const bankRateAmount = document.getElementById('bank_rate_amount');
  const cwtAmount = document.getElementById('cwt_amount');
  const cwtRate = document.getElementById('cwt_rate');
  const ccAmount = document.getElementById('cc_amount');
  const chargeSlipNo = document.getElementById('charge_slip_no');


  let validTpMop = false;
  const tpField = document.getElementById('tp');
  const tpTermField = document.getElementById('tp_term');
  const tpRateField = document.getElementById('tp_rate');
  const tpRateAmountField = document.getElementById('tp_rate_amount');
  const tpCwtField = document.getElementById('tp_cwt');
  const tpCwtAmountField = document.getElementById('tp_cwt_amount');
  const tpAmountField = document.getElementById('tp_amount');


  const tiCodeField = document.getElementById('ti_code');
  const tiModelIdField = document.getElementById('ti_model_id');
  const tiModelField = document.getElementById('ti_model');
  const tiColorIdField = document.getElementById('ti_color_id');
  const tiColorField = document.getElementById('ti_color');
  const tiAmountField = document.getElementById('ti_amount');

  const cashReceiveField = document.getElementById('cash_receive');

  let currentIndex = 1;
  let total = 0;

  checkInputCustomer(customerNameField.value);

  if (oldItems) {
    oldItems.forEach(item => {
        const row = itemList.querySelector(`tr[data-row="${currentIndex}"]`);
        if (!row) return;

        const qty = item.qty;
        const price = parseFloat(item.price);
        const subtotal = qty * price;
        const cost = item.cost;
        total += subtotal;

        row.querySelector('.row-index').textContent = currentIndex;
        row.querySelector('.list-item-code').textContent = item.code;
        row.querySelector('.list-item-desc').textContent = item.desc;
        row.querySelector('.list-item-qty').textContent = qty;
        row.querySelector('.list-item-price').textContent = formatCurrency(price.toFixed(2));
        row.querySelector('.list-item-subtotal').textContent = formatCurrency(subtotal.toFixed(2));
        row.querySelector('.list-item-cost').textContent = cost;
        row.querySelector('.list-item-id').textContent = item.itemId;
        row.querySelector('.list-item-price-orig').textContent = formatCurrency(price.toFixed(2));

        currentIndex++;
    });
    totalAmount.textContent = formatCurrency(total.toFixed(2));
  }

  if (mop.value == 2) {
    ccTerminal.disabled = false;
    ccBank.disabled = false;
    ccTerm.disabled = false;
    if (ccBank.value && ccTerm.value) {
      validCcMop = true;
    }
  }

  if (mop.value == 4) {
    tpField.disabled = false;
    tpTermField.disabled = false;
    if (tpField.value && tpTermField.value) {
      validTpMop = true;
    }
  }

  function handleEnterKey(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      if (currentIndex > 10) {
        showSnackbar('Maximum input allowed.');
        return;
      }

      const code = itemInput.value;
      if (!code) {
        showSnackbar('Item code is required.');
        return;
      }
      
      axios.get('/item/search-item', {
        params: { code: code }
      })
      .then(res => {
          if (res.data.exists) {
            const itemData = res.data.data;
            const allCodes = itemList.querySelectorAll('.list-item-code');
            if ([...allCodes].some(td => td.textContent === itemData.code)) {
              showSnackbar('Item already added.');
              return;
            } else {
              const row = itemList.querySelector(`tr[data-row="${currentIndex}"]`);
              if (!row) return;

              const qty = qtyInput.value || 1;
              const priceOrig = parseFloat(itemData.model_file.price || 0);
              let newPrice = priceOrig;
              let subtotal = qty * newPrice;
              const cost = itemData.cost;
              if (validCcMop) {
                const bankRateCharge = newPrice * bankRate.value * 0.01;
                const cwtCharge = newPrice * cwtRate.value * 0.01;
                newPrice = newPrice + bankRateCharge + cwtCharge;
                subtotal = qty * newPrice;
                bankRateAmount.value = parseFloat(bankRateAmount.value || 0) + parseFloat(bankRateCharge);
                cwtAmount.value = parseFloat(cwtAmount.value || 0) + cwtCharge;                
              }

              if (validTpMop) {
                const bankRateCharge = newPrice * tpRateField.value * 0.01;
                const cwtCharge = newPrice * tpCwtField.value * 0.01;
                newPrice = newPrice + bankRateCharge + cwtCharge;
                subtotal = qty * newPrice;
                tpRateAmountField.value = parseFloat(tpRateAmountField.value || 0) + parseFloat(bankRateCharge);
                tpCwtAmountField.value = parseFloat(tpCwtAmountField.value || 0) + cwtCharge;                
              }

              total += subtotal;
              if (validCcMop) {
                ccAmount.value = formatCurrency(total);
              }
              if (validTpMop) {
                tpAmountField.value = formatCurrency(total);
              }

              row.querySelector('.row-index').textContent = currentIndex;
              row.querySelector('.list-item-code').textContent = itemData.code;
              row.querySelector('.list-item-desc').textContent = itemData.model_file.description;
              row.querySelector('.list-item-qty').textContent = qty;
              row.querySelector('.list-item-price').textContent = formatCurrency(newPrice.toFixed(2));
              row.querySelector('.list-item-subtotal').textContent = formatCurrency(subtotal.toFixed(2));
              row.querySelector('.list-item-cost').textContent = cost;
              row.querySelector('.list-item-id').textContent = itemData.id;
              row.querySelector('.list-item-price-orig').textContent = priceOrig;

              totalAmount.textContent = formatCurrency(total.toFixed(2));

              currentIndex++;
              itemInput.value = '';
            }
          } else {
            showSnackbar(code + ' not found.');
          }
      })
      .catch(err => {
        showSnackbar('An unexpected error occurred.');
      });
    }
  }

  function handleControNolEnterKey(e) {
    if (e.key === 'Enter') {
      e.preventDefault();

      if (!controlNo.value) {
        showSnackbar('Control number is required.');
        return;
      }

      handleViewSalesOrder(company.value, branch.value, controlNo.value);
    }
  }
  
  function handleClearButton(e) {
    document.getElementById('item_code').value = '';
    document.getElementById('item_qty').value = 1;
    currentIndex = 1;
    total = 0;
    totalAmount.textContent = '0.00';
    bankRateAmount.value = '';
    cwtAmount.value = '';
    ccAmount.value = '';

    itemList.querySelectorAll('tr').forEach((row, index) => {
      if (index === 10) return;
      row.querySelectorAll('td').forEach(cell => cell.textContent = '');
    });
  }

  function handleSaveButton(e) {
    e.preventDefault();

    const items = [];
    const rows = itemList.querySelectorAll('tr');

    if (!customerIdField.value) {
      showSnackbar('Please select customer in list.');
      return;
    }

    if (currentIndex === 1) {
      showSnackbar('No items to save.');
      return;
    } else {
      rows.forEach((row, index) => {
        if (index === rows.length - 1) return; // skip TOTAL row
  
        const code = row.querySelector('.list-item-code')?.textContent.trim();
        const desc = row.querySelector('.list-item-desc')?.textContent.trim();
        const qty = row.querySelector('.list-item-qty')?.textContent.trim();
        const price = row.querySelector('.list-item-price')?.textContent.replace(/,/g, '');
        const subtotal = row.querySelector('.list-item-subtotal')?.textContent.replace(/,/g, '');
        const cost = row.querySelector('.list-item-cost')?.textContent.replace(/,/g, '');
        const itemId = row.querySelector('.list-item-id')?.textContent.trim();
        const priceOrig = row.querySelector('.list-item-price-orig')?.textContent.replace(/,/g, '');
  
        if (code) {
          items.push({ code, desc, qty, price, subtotal, cost, itemId, priceOrig });
        }
      });
  
      itemsJsonField.value = JSON.stringify(items);
      document.getElementById('method-field').value = 'POST';
      salesOrderForm.setAttribute('action', 'sales-order');
      salesOrderForm.submit()
    }
  }

  function handleUpdateButton(e) {
    e.preventDefault();

    const items = [];
    const rows = itemList.querySelectorAll('tr');

    if (currentIndex === 1) {
      showSnackbar('No items to save.');
      return;
    } else {
      rows.forEach((row, index) => {
        if (index === rows.length - 1) return; // skip TOTAL row
  
        const code = row.querySelector('.list-item-code')?.textContent.trim();
        const desc = row.querySelector('.list-item-desc')?.textContent.trim();
        const qty = row.querySelector('.list-item-qty')?.textContent.trim();
        const price = row.querySelector('.list-item-price')?.textContent.replace(/,/g, '');
        const subtotal = row.querySelector('.list-item-subtotal')?.textContent.replace(/,/g, '');
        const cost = row.querySelector('.list-item-cost')?.textContent.replace(/,/g, '');
        const itemId = row.querySelector('.list-item-id')?.textContent.trim();
        const priceOrig = row.querySelector('.list-item-price-orig')?.textContent.replace(/,/g, '');
  
        if (code) {
          items.push({ code, desc, qty, price, subtotal, cost, itemId, priceOrig });
        }
      });
  
      itemsJsonField.value = JSON.stringify(items);
      document.getElementById('method-field').value = 'PATCH';
      salesOrderForm.setAttribute('action', 'sales-order');
      salesOrderForm.submit()
    }
  }

  function handleControlArrow(action) {
    let newControlNo = parseFloat(controlNo.value);
    if (action == 'prev') {
      if(controlNo.value !== 1) {
        newControlNo -= 1;
      }
    } else {
      if (newControlNo === 1){
        cnPrevBtn.disabled = false;
        cnPrevBtn.classList.remove('bg-gray-500', 'cursor-not-allowed');
        cnPrevBtn.classList.add('bg-blue-500', 'hover:bg-blue-400');
      }
      newControlNo += 1;
    }

    if (newControlNo === 1){
      cnPrevBtn.disabled = true;
      cnPrevBtn.classList.remove('bg-blue-500', 'hover:bg-blue-400');
      cnPrevBtn.classList.add('bg-gray-500', 'cursor-not-allowed');
    }

    controlNo.value = newControlNo;
    handleViewSalesOrder(company.value, branch.value, newControlNo)
  }

  function handleViewSalesOrder(companyId, branchId, newControlNo) {
    handleClearButton();
    axios.get('/sales-order/search', {
        params: { companyId, branchId, controlNo: newControlNo}
      })
      .then(res => {
          if (res.data.exists) {
            saveBtn.classList.add('hidden');
            updateBtn.classList.remove('hidden');
            cnNextBtn.disabled = false;
            cnNextBtn.classList.remove('bg-gray-500', 'cursor-not-allowed');
            cnNextBtn.classList.add('bg-blue-500', 'hover:bg-blue-400');
            const salesOrderData = res.data.salesOrder;
            const customerData = res.data.customer;
            const itemsData = res.data.items;

            invoiceNo.value = salesOrderData.invoice_no;
            invoiceDate.value = salesOrderData.invoice_date;
            customerIdField.value = customerData.id;
            customerNameField.value = customerData.name;
            customerAddressField.value = customerData.address;
            mop.value = salesOrderData.mode_of_payment_id;

            itemsData.forEach(item => {
              const row = itemList.querySelector(`tr[data-row="${currentIndex}"]`);
              if (!row) return;

              const qty = item.qty;
              const price = parseFloat(item.price);
              const subtotal = qty * price;
              const cost = item.cost;
              total += subtotal;

              row.querySelector('.row-index').textContent = currentIndex;
              row.querySelector('.list-item-code').textContent = item.item.code;
              row.querySelector('.list-item-desc').textContent = item.item.model_file.description;
              row.querySelector('.list-item-qty').textContent = qty;
              row.querySelector('.list-item-price').textContent = formatCurrency(price.toFixed(2));
              row.querySelector('.list-item-subtotal').textContent = formatCurrency(subtotal.toFixed(2));
              row.querySelector('.list-item-cost').textContent = cost;
              row.querySelector('.list-item-id').textContent = item.id;
              row.querySelector('.list-item-price-orig').textContent = item.price_orig;

              currentIndex++;
            });
            totalAmount.textContent = formatCurrency(total.toFixed(2));

            if (mop.value == 2) {
              validCcMop = true;
              ccTerminal.disabled = false;
              ccBank.disabled = false;
              ccTerm.disabled = false;

              ccTerminal.value = salesOrderData.cc_terminal_id;
              ccBank.value = salesOrderData.cc_bank_id;
              ccTerm.value = salesOrderData.cc_term_id;
              bankRate.value = salesOrderData.bank_rate;
              bankRateAmount.value = salesOrderData.bank_rate_amount;
              cwtRate.value = salesOrderData.cwt_rate;
              cwtAmount.value = salesOrderData.cwt_amount;
              ccAmount.value = formatCurrency(total.toFixed(2));
              chargeSlipNo.value = salesOrderData.charge_slip_no;
            }

            if (salesOrderData.ti_item_id) {
              const tiItemsData = res.data.tiItem;
              tiCodeField.value = tiItemsData.code;
              tiModelIdField.value = tiItemsData.model_file_id;
              tiModelField.value = tiItemsData.model_file.description;
              tiColorIdField.value = tiItemsData.color_id;
              tiColorField.value = tiItemsData.color.name;
              tiAmountField.value = formatCurrency(tiItemsData.cost);
            }

          } else {
            updateBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
            cnNextBtn.disabled = true;
            cnNextBtn.classList.remove('bg-blue-500', 'hover:bg-blue-400');
            cnNextBtn.classList.add('bg-gray-500', 'cursor-not-allowed');
            invoiceNo.value = '';
            invoiceDate.value = formattedToday;
            customer.value = '';
            name.value = '';
            address.value = '';
            mop.value = '';
            showSnackbar('Sales transaction not found.');
          }
      })
      .catch(err => {
        showSnackbar('An unexpected error occurred.');
      });
  }

  function handleMopOnchange() {
    validCcMop = false;
    ccTerminal.value = '';
    ccBank.value = '';
    ccTerm.value = '';
    bankRate.value = '';
    bankRateAmount.value = '';
    cwtAmount.value = '';
    cwtRate.value = '';
    ccAmount.value = '';
    chargeSlipNo.value = '';
    ccTerminal.disabled = true;
    ccBank.disabled = true;
    ccTerm.disabled = true;

    tpField.value = '';
    tpTermField.value = '';
    tpRateField.value = '';
    tpRateAmountField.value = '';
    tpCwtField.value = '';
    tpCwtAmountField.value = '';
    tpField.disabled = true;
    tpTermField.disabled = true;

    tiCodeField.value = '';
    tiModelField.value = '';
    tiColorField.value = '';
    tiAmountField.value = '';

    if(mop.value == 2) {
      ccTerminal.disabled = false;
      ccBank.disabled = false;
      ccTerm.disabled = false;
    } else if(mop.value == 4) {
      tpField.disabled = false;
      tpTermField.disabled = false;
    }
    handleClearButton();
  }

  function handleCcBankRates() {
    const ccTerminalId = ccTerminal.value;
    const ccBankId = ccBank.value;
    const ccTermId = ccTerm.value;

    if (ccBankId && ccTermId ) {
      validCcMop = true;
      axios.get('/bank-rate/search', {
        params: { ccBankId, ccTermId}
      })
      .then(res => {
          if (res.data.exists) {            
            const ccBankRateData = res.data.data;
            if (ccBankRateData.active == 1) {
              bankRate.value = ccBankRateData.rate;
              cwtRate.value = ccBankRateData.cwt;
              updateItemList();
            } else {
              showSnackbar('Credit card bank terms not available.');
              ccBank.value = '';
              ccTerm.value = '';
              bankRate.value = '';
              bankRateAmount.value = '';
              cwtRate.value = '';
              cwtAmount.value = '';
              ccAmount.value = '';
            }
          } else {            
            showSnackbar('Credit card bank terms not available.');
          }
      })
      .catch(err => {
        showSnackbar('An unexpected error occurred.');
      });
    } else {
      validCcMop = false;
    }
  }
  
  function handleTpRates() {
    const tpId = tpField.value;
    const tpTermId = tpTermField.value;

    if (tpId && tpTermId ) {
      validTpMop = true;
      axios.get('/tp-rate/search', {
        params: { tpId, tpTermId}
      })
      .then(res => {
        if (res.data.exists) {            
          const tpRateData = res.data.data;
          if (tpRateData.active == 1) {
            tpRateField.value = tpRateData.rate;
            tpCwtField.value = tpRateData.cwt;
            updateItemList();
          } else {
            showSnackbar('Third party rate not available.');
            tpField.value = '';
            tpTermField.value = '';
            tpRateField.value = '';
            tpRateAmountField.value = '';
            tpCwtField.value = '';
            tpCwtAmountField.value = '';
          }
        } else {            
          showSnackbar('Third party rate not available.');
        }
      })
      .catch(err => {
        showSnackbar('An unexpected error occurred.');
      });
    } else {
      validCcMop = false;
    }
  }

  function updateItemList() {
    const rows = itemList.querySelectorAll('tr');
    if (currentIndex !== 1) {
      total = 0;
      let cashReceiveAvail = parseFloat(cashReceiveField.value);
      rows.forEach((row, index) => {
        if (!row) return;
        if (index >= currentIndex - 1) return;

        const qty = row.querySelector('.list-item-qty')?.textContent.trim();
        const priceOrig = row.querySelector('.list-item-price-orig')?.textContent.replace(/,/g, '');

        let bankRateCharge = 0;
        let cwtCharge = 0;
        if (validCcMop) {
          bankRateCharge = (parseFloat(priceOrig) * parseFloat(bankRate.value) * 0.01);
          cwtCharge = (parseFloat(priceOrig) * parseFloat(cwtRate.value) * 0.01);
        } else if(validTpMop) {
          bankRateCharge = (parseFloat(priceOrig) * parseFloat(tpRateField.value) * 0.01);
          cwtCharge = (parseFloat(priceOrig) * parseFloat(tpCwtField.value) * 0.01);
        }
        let newPrice = parseFloat(priceOrig) + bankRateCharge + cwtCharge;

        if (cashReceiveAvail > 0) {
          if (cashReceiveAvail > priceOrig) {
            cashReceiveAvail -= priceOrig;
            newPrice = parseFloat(priceOrig);
          } else {
            if (validCcMop) {
              bankRateCharge = (parseFloat(priceOrig - cashReceiveAvail) * parseFloat(bankRate.value) * 0.01);
              cwtCharge = (parseFloat(priceOrig - cashReceiveAvail) * parseFloat(cwtRate.value) * 0.01);
            } else if(validTpMop) {
              bankRateCharge = (parseFloat(priceOrig - cashReceiveAvail) * parseFloat(tpRateField.value) * 0.01);
              cwtCharge = (parseFloat(priceOrig - cashReceiveAvail) * parseFloat(tpCwtField.value) * 0.01);
            }
            newPrice = parseFloat(priceOrig) + bankRateCharge + cwtCharge;
            cashReceiveAvail = 0;
          }
        }

        const subtotal = qty * newPrice;
        total += subtotal;
        row.querySelector('.list-item-price').textContent = formatCurrency(newPrice.toFixed(2));
        row.querySelector('.list-item-subtotal').textContent = formatCurrency(subtotal.toFixed(2));
        if (validCcMop) {
          bankRateAmount.value = formatCurrency(bankRateCharge.toFixed(2));
          cwtAmount.value = formatCurrency(cwtCharge.toFixed(2));
        } else if(validTpMop) {
          tpRateAmountField.value = formatCurrency(bankRateCharge.toFixed(2));
          tpCwtAmountField.value = formatCurrency(cwtCharge.toFixed(2));
        }
      });

      totalAmount.textContent = formatCurrency(total.toFixed(2));
      if (validCcMop) {
        ccAmount.value = formatCurrency(total.toFixed(2));
      } else if(validTpMop) {
        tpAmountField.value = formatCurrency(total.toFixed(2));
      }
    }
  }

  function handleCashReceiveEnterKey(e) {
    if (e.key === 'Enter') {
      e.preventDefault();
      updateItemList();
    }
  }

  function handleInputCustomer() {
    const val = this.value;
    checkInputCustomer(val)
  }

  function checkInputCustomer(val) {
    const dataList = document.getElementById("customer_name_list").options;
    let found = false;
    for (let option of dataList) {
        if (option.value === val) {
            customerAddressField.value = option.dataset.address;
            customerIdField.value = option.dataset.id;
            found = true;
        }
    }
    if (!found) {
      customerAddressField.value = '';
      customerIdField.value = '';
    }
  }

  function handleInputTiModel() {
    const val = this.value;
    const dataList = document.getElementById("ti_model_list").options;
    let found = false;
    for (let option of dataList) {
        if (option.value === val) {
            tiModelIdField.value = option.dataset.id;
            found = true;
        }
    }
    if (!found) {
      tiModelIdField.value = '';
    }
  }

  function handleInputTiColor() {
    const val = this.value;
    const dataList = document.getElementById("ti_color_list").options;
    let found = false;
    for (let option of dataList) {
        if (option.value === val) {
            tiColorIdField.value = option.dataset.id || '';
            found = true;
        }
    }
    if (!found) {
      tiColorIdField.value = '';
    }
  }

  itemInput.addEventListener('keypress', handleEnterKey);
  qtyInput.addEventListener('keypress', handleEnterKey);
  controlNo.addEventListener('keypress', handleControNolEnterKey);
  cashReceiveField.addEventListener('keypress', handleCashReceiveEnterKey);
  clearBtn.addEventListener('click', handleClearButton);
  saveBtn.addEventListener('click', handleSaveButton);
  updateBtn.addEventListener('click', handleUpdateButton);
  cnPrevBtn.addEventListener('click', () => handleControlArrow('prev'));
  cnNextBtn.addEventListener('click', () => handleControlArrow('next'));
  mop.addEventListener('change', handleMopOnchange);
  ccBank.addEventListener('change', handleCcBankRates);
  ccTerm.addEventListener('change', handleCcBankRates);
  tpField.addEventListener('change', handleTpRates);
  tpTermField.addEventListener('change', handleTpRates);
  customerNameField.addEventListener('input', handleInputCustomer);
  tiModelField.addEventListener('input', handleInputTiModel);
  tiColorField.addEventListener('input', handleInputTiColor);

  clearInputErrorsOnChange();
});
import axios from 'axios';
import showSnackbar from './utils/snackbar';
import formatCurrency from './utils/formatCurrency';
import clearInputErrorsOnChange from './utils/clearInputError';

window.showSnackbar = showSnackbar;

document.addEventListener('DOMContentLoaded', function () {
  const customerDepositForm = document.getElementById('customer-deposit-form');
  const companyField = document.getElementById('company');
  const branchField = document.getElementById('branch');
  const controlNoField = document.getElementById('control_no');
  const receiptNoField = document.getElementById('receipt_no');
  const customerIdField = document.getElementById('customer_id');
  const customerNameField = document.getElementById('customer_name');
  const customerAddressField = document.getElementById('customer_address');
  const customerContactNoField = document.getElementById('customer_contact_no');
  const amountField = document.getElementById('amount');
  const addressField = document.getElementById('address');
  const remarksField = document.getElementById('remarks');
  const saveBtn = document.getElementById('save_btn');
  const updateBtn = document.getElementById('update_btn');
  const deleteBtn = document.getElementById('delete_btn');
  const clearBtn = document.getElementById('clear_btn');
  const cnPrevBtn = document.getElementById('cn_prev');
  const cnNextBtn = document.getElementById('cn_next');
  const customerAddressError = document.getElementById('error-customer_address');
  const customerContactNoError = document.getElementById('error-customer_contact_no');
  const modelFileIdField = document.getElementById('model_file_id');
  const modelFileNameField = document.getElementById('model_file_name');

  const today = new Date();
  const formattedToday = today.toISOString().split('T')[0];

  // checkInputCustomer(customerNameField.value);

  function handleControNolEnterKey(e) {
    if (e.key === 'Enter') {
      e.preventDefault();

      if (!this.value) {
        showSnackbar('Control number is required.');
        return;
      }

      handleViewCustomerDeposit(branchField.value, this.value);
    }
  }
  
  function handleClearButton(e) {
    branchField.value = '';
    controlNoField.value = '';
    cnPrevBtn.disabled = true;
    cnPrevBtn.classList.remove('bg-blue-500', 'hover:bg-blue-400');
    cnPrevBtn.classList.add('bg-gray-500', 'cursor-not-allowed');
    cnNextBtn.disabled = true;
    cnNextBtn.classList.remove('bg-blue-500', 'hover:bg-blue-400');
    cnNextBtn.classList.add('bg-gray-500', 'cursor-not-allowed');
    saveBtn.classList.remove('hidden');
    updateBtn.classList.add('hidden');
    clearOnSearch();
  }

  function clearOnSearch() {
    companyField.value = '';
    customerIdField.value = '';
    customerNameField.value = '';
    customerAddressField.value = '';
    customerContactNoField.value = '';
    modelFileIdField.value = '';
    modelFileNameField.value = '';
    amountField.value = '0.00';
    addressField.value = '';
    remarksField.value = '';
  }

  function handleSaveButton(e) {
    e.preventDefault();

    document.getElementById('method-field').value = 'POST';
    customerDepositForm.setAttribute('action', 'customer-deposit');
    customerDepositForm.submit()
  }

  function handleUpdateButton(e) {
    e.preventDefault();
    
    document.getElementById('method-field').value = 'PATCH';
    customerDepositForm.setAttribute('action', 'customer-deposit');
    customerDepositForm.submit()
  }

  function handleControlArrow(action) {
    let newControlNo = parseInt(controlNoField.value);
    if (action == 'prev') {
      if(controlNoField.value !== 1) {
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

    controlNoField.value = newControlNo;
    handleViewCustomerDeposit(branchField.value, newControlNo)
  }

  function handleViewCustomerDeposit(branchId, newControlNo) {
    clearOnSearch();
    axios.get('/customer-deposit/search', {
        params: { branchId, controlNo: newControlNo}
      })
      .then(res => {
          if (res.data.exists) {
            saveBtn.classList.add('hidden');
            updateBtn.classList.remove('hidden');
            deleteBtn.classList.remove('hidden');
            cnNextBtn.disabled = false;
            cnNextBtn.classList.remove('bg-gray-500', 'cursor-not-allowed');
            cnNextBtn.classList.add('bg-blue-500', 'hover:bg-blue-400');
            const data = res.data.data;
            companyField.value = data.company_id;
            receiptNoField.value = data.receipt_no;
            customerIdField.value = data.customer.id;
            customerNameField.value = data.customer.name;
            customerAddressField.value = data.customer.address;
            customerContactNoField.value = data.customer.contact_no;
            modelFileIdField.value = data.model_file.id;
            modelFileNameField.value = data.model_file.description;
            amountField.value = data.amount;
            addressField.value = data.address;
            remarksField.value = data.remarks;
          } else {
            updateBtn.classList.add('hidden');
            deleteBtn.classList.add('hidden');
            saveBtn.classList.remove('hidden');
            cnNextBtn.disabled = true;
            cnNextBtn.classList.remove('bg-blue-500', 'hover:bg-blue-400');
            cnNextBtn.classList.add('bg-gray-500', 'cursor-not-allowed');
            showSnackbar('Customer deposit not found.');
          }
      })
      .catch(err => {
        showSnackbar('An unexpected error occurred.');
      });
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
            customerIdField.value = option.dataset.id;
            customerAddressField.value = option.dataset.address;
            customerContactNoField.value = option.dataset.contact_no;
            if (customerAddressError) {
              customerAddressError.innerHTML = '';
              customerContactNoError.innerHTML = '';
            }
            found = true;
        }
    }
    if (!found) {
      customerIdField.value = '';
      customerAddressField.value = '';
      customerContactNoField.value = '';
    }
  }

  function handleInputModelFile() {
    const val = this.value;
    checkInputModelFile(val)
  }

  function checkInputModelFile(val) {
    const dataList = document.getElementById("model_file_name_list").options;
    let found = false;
    for (let option of dataList) {
        if (option.value === val) {
            modelFileIdField.value = option.dataset.id;
            found = true;
        }
    }
    if (!found) {
      modelFileIdField.value = '';
    }
  }

  function handleBranchOnchange() {
    const branchId = this.value;
    if (branchId) {
      axios.get('/customer-deposit/search', {
        params: { branchId }
      })
      .then(res => {
          if (res.data.exists) {
            const data = res.data.data;
            controlNoField.value = parseInt(data.control_no) + 1;
          } else {
            controlNoField.value = '1';
          }
      })
      .catch(err => {
        showSnackbar('An unexpected error occurred.');
      });

      cnPrevBtn.disabled = false;
      cnPrevBtn.classList.remove('bg-gray-500', 'cursor-not-allowed');
      cnPrevBtn.classList.add('bg-blue-500', 'hover:bg-blue-400');
    }
    
  }

  controlNoField.addEventListener('keypress', handleControNolEnterKey);
  clearBtn.addEventListener('click', handleClearButton);
  saveBtn.addEventListener('click', handleSaveButton);
  updateBtn.addEventListener('click', handleUpdateButton);
  cnPrevBtn.addEventListener('click', () => handleControlArrow('prev'));
  cnNextBtn.addEventListener('click', () => handleControlArrow('next'));
  customerNameField.addEventListener('input', handleInputCustomer);
  modelFileNameField.addEventListener('input', handleInputModelFile);
  branchField.addEventListener('change', handleBranchOnchange);

  clearInputErrorsOnChange();
});
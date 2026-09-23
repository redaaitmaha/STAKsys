import Alpine from 'alpinejs';

// app.scss imports every partial under componets/ (buttons, cards, forms,
// modals, the ui/* components, the message thread, …).
import '../scss/app.scss';

import './bootstrap';

// Real-time — sets window.Echo (Reverb, spoken over the Pusher protocol).
import './echo';

// The Blade components boot straight from x-data, e.g.
// x-data="stakCombobox({ ... })", so these factories have to exist as globals
// before Alpine walks the DOM. Without them the components throw on init and
// leave their markup inert.
import combobox from './components/combobox';
import currencyInput from './components/currency-input';
import datePicker from './components/date-picker';
import conversationThread from './components/conversation-thread';
import toastStore from './components/toasts';

window.stakCombobox = combobox;
window.stakCurrency = currencyInput;
window.stakDatePicker = datePicker;
window.conversationThread = conversationThread;

// <x-toast> reads $store.toast.items and the layouts push session flashes into it.
Alpine.store('toast', toastStore());

Alpine.start();

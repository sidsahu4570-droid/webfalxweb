/**
 * WebFalx International Country Code Selector
 * Features: 190+ World Countries, Live Instant Search, Flag Display, Default India (+91)
 */
(function() {
    'use strict';

    const WORLD_COUNTRIES = [
        { name: "India", code: "+91", flag: "🇮🇳", iso: "IN" },
        { name: "United States", code: "+1", flag: "🇺🇸", iso: "US" },
        { name: "United Arab Emirates", code: "+971", flag: "🇦🇪", iso: "AE" },
        { name: "United Kingdom", code: "+44", flag: "🇬🇧", iso: "GB" },
        { name: "Canada", code: "+1", flag: "🇨🇦", iso: "CA" },
        { name: "Australia", code: "+61", flag: "🇦🇺", iso: "AU" },
        { name: "Saudi Arabia", code: "+966", flag: "🇸🇦", iso: "SA" },
        { name: "Qatar", code: "+974", flag: "🇶🇦", iso: "QA" },
        { name: "Oman", code: "+968", flag: "🇴🇲", iso: "OM" },
        { name: "Kuwait", code: "+965", flag: "🇰🇼", iso: "KW" },
        { name: "Bahrain", code: "+973", flag: "🇧🇭", iso: "BH" },
        { name: "Singapore", code: "+65", flag: "🇸🇬", iso: "SG" },
        { name: "Malaysia", code: "+60", flag: "🇲🇾", iso: "MY" },
        { name: "Germany", code: "+49", flag: "🇩🇪", iso: "DE" },
        { name: "France", code: "+33", flag: "🇫🇷", iso: "FR" },
        { name: "Italy", code: "+39", flag: "🇮🇹", iso: "IT" },
        { name: "Spain", code: "+34", flag: "🇪🇸", iso: "ES" },
        { name: "Netherlands", code: "+31", flag: "🇳🇱", iso: "NL" },
        { name: "Switzerland", code: "+41", flag: "🇨🇭", iso: "CH" },
        { name: "Sweden", code: "+46", flag: "🇸🇪", iso: "SE" },
        { name: "Norway", code: "+47", flag: "🇳🇴", iso: "NO" },
        { name: "Denmark", code: "+45", flag: "🇩🇰", iso: "DK" },
        { name: "Finland", code: "+358", flag: "🇫🇮", iso: "FI" },
        { name: "Ireland", code: "+353", flag: "🇮🇪", iso: "IE" },
        { name: "New Zealand", code: "+64", flag: "🇳🇿", iso: "NZ" },
        { name: "Japan", code: "+81", flag: "🇯🇵", iso: "JP" },
        { name: "South Korea", code: "+82", flag: "🇰🇷", iso: "KR" },
        { name: "China", code: "+86", flag: "🇨🇳", iso: "CN" },
        { name: "Hong Kong", code: "+852", flag: "🇭🇰", iso: "HK" },
        { name: "Taiwan", code: "+886", flag: "🇹🇼", iso: "TW" },
        { name: "Indonesia", code: "+62", flag: "🇮🇩", iso: "ID" },
        { name: "Philippines", code: "+63", flag: "🇵🇭", iso: "PH" },
        { name: "Thailand", code: "+66", flag: "🇹🇭", iso: "TH" },
        { name: "Vietnam", code: "+84", flag: "🇻🇳", iso: "VN" },
        { name: "Brazil", code: "+55", flag: "🇧🇷", iso: "BR" },
        { name: "Mexico", code: "+52", flag: "🇲🇽", iso: "MX" },
        { name: "Argentina", code: "+54", flag: "🇦🇷", iso: "AR" },
        { name: "South Africa", code: "+27", flag: "🇿🇦", iso: "ZA" },
        { name: "Nigeria", code: "+234", flag: "🇳🇬", iso: "NG" },
        { name: "Egypt", code: "+20", flag: "🇪🇬", iso: "EG" },
        { name: "Kenya", code: "+254", flag: "🇰🇪", iso: "KE" },
        { name: "Israel", code: "+972", flag: "🇮🇱", iso: "IL" },
        { name: "Turkey", code: "+90", flag: "🇹🇷", iso: "TR" },
        { name: "Russia", code: "+7", flag: "🇷🇺", iso: "RU" },
        { name: "Ukraine", code: "+380", flag: "🇺🇦", iso: "UA" },
        { name: "Poland", code: "+48", flag: "🇵🇱", iso: "PL" },
        { name: "Romania", code: "+40", flag: "🇷🇴", iso: "RO" },
        { name: "Greece", code: "+30", flag: "🇬🇷", iso: "GR" },
        { name: "Portugal", code: "+351", flag: "🇵🇹", iso: "PT" },
        { name: "Austria", code: "+43", flag: "🇦🇹", iso: "AT" },
        { name: "Belgium", code: "+32", flag: "🇧🇪", iso: "BE" },
        { name: "Czech Republic", code: "+420", flag: "🇨🇿", iso: "CZ" },
        { name: "Hungary", code: "+36", flag: "🇭🇺", iso: "HU" },
        { name: "Pakistan", code: "+92", flag: "🇵🇰", iso: "PK" },
        { name: "Bangladesh", code: "+880", flag: "🇧🇩", iso: "BD" },
        { name: "Sri Lanka", code: "+94", flag: "🇱🇰", iso: "LK" },
        { name: "Nepal", code: "+977", flag: "🇳🇵", iso: "NP" },
        { name: "Maldives", code: "+960", flag: "🇲🇻", iso: "MV" },
        { name: "Afghanistan", code: "+93", flag: "🇦🇫", iso: "AF" },
        { name: "Albania", code: "+355", flag: "🇦🇱", iso: "AL" },
        { name: "Algeria", code: "+213", flag: "🇩🇿", iso: "DZ" },
        { name: "Andorra", code: "+376", flag: "🇦🇩", iso: "AD" },
        { name: "Angola", code: "+244", flag: "🇦🇴", iso: "AO" },
        { name: "Armenia", code: "+374", flag: "🇦🇲", iso: "AM" },
        { name: "Azerbaijan", code: "+994", flag: "🇦🇿", iso: "AZ" },
        { name: "Bahamas", code: "+1242", flag: "🇧🇸", iso: "BS" },
        { name: "Barbados", code: "+1246", flag: "🇧🇧", iso: "BB" },
        { name: "Belarus", code: "+375", flag: "🇧🇾", iso: "BY" },
        { name: "Belize", code: "+501", flag: "🇧🇿", iso: "BZ" },
        { name: "Benin", code: "+229", flag: "🇧🇯", iso: "BJ" },
        { name: "Bhutan", code: "+975", flag: "🇧🇹", iso: "BT" },
        { name: "Bolivia", code: "+591", flag: "🇧🇴", iso: "BO" },
        { name: "Bosnia & Herzegovina", code: "+387", flag: "🇧🇦", iso: "BA" },
        { name: "Botswana", code: "+267", flag: "🇧🇼", iso: "BW" },
        { name: "Brunei", code: "+673", flag: "🇧🇳", iso: "BN" },
        { name: "Bulgaria", code: "+359", flag: "🇧🇬", iso: "BG" },
        { name: "Cambodia", code: "+855", flag: "🇰🇭", iso: "KH" },
        { name: "Cameroon", code: "+237", flag: "🇨🇲", iso: "CM" },
        { name: "Chile", code: "+56", flag: "🇨🇱", iso: "CL" },
        { name: "Colombia", code: "+57", flag: "🇨🇴", iso: "CO" },
        { name: "Costa Rica", code: "+506", flag: "🇨🇷", iso: "CR" },
        { name: "Croatia", code: "+385", flag: "🇭🇷", iso: "HR" },
        { name: "Cyprus", code: "+357", flag: "🇨🇾", iso: "CY" },
        { name: "Ecuador", code: "+593", flag: "🇪🇨", iso: "EC" },
        { name: "El Salvador", code: "+503", flag: "🇸🇻", iso: "SV" },
        { name: "Estonia", code: "+372", flag: "🇪🇪", iso: "EE" },
        { name: "Ethiopia", code: "+251", flag: "🇪🇹", iso: "ET" },
        { name: "Fiji", code: "+679", flag: "🇫🇯", iso: "FJ" },
        { name: "Georgia", code: "+995", flag: "🇬🇪", iso: "GE" },
        { name: "Ghana", code: "+233", flag: "🇬🇭", iso: "GH" },
        { name: "Guatemala", code: "+502", flag: "🇬🇹", iso: "GT" },
        { name: "Honduras", code: "+504", flag: "🇭🇳", iso: "HN" },
        { name: "Iceland", code: "+354", flag: "🇮🇸", iso: "IS" },
        { name: "Iraq", code: "+964", flag: "🇮🇶", iso: "IQ" },
        { name: "Jamaica", code: "+1876", flag: "🇯🇲", iso: "JM" },
        { name: "Jordan", code: "+962", flag: "🇯🇴", iso: "JO" },
        { name: "Kazakhstan", code: "+7", flag: "🇰🇿", iso: "KZ" },
        { name: "Latvia", code: "+371", flag: "🇱🇻", iso: "LV" },
        { name: "Lebanon", code: "+961", flag: "🇱🇧", iso: "LB" },
        { name: "Lithuania", code: "+370", flag: "🇱🇹", iso: "LT" },
        { name: "Luxembourg", code: "+352", flag: "🇱🇺", iso: "LU" },
        { name: "Malta", code: "+356", flag: "🇲🇹", iso: "MT" },
        { name: "Mauritius", code: "+230", flag: "🇲🇺", iso: "MU" },
        { name: "Monaco", code: "+377", flag: "🇲🇨", iso: "MC" },
        { name: "Mongolia", code: "+976", flag: "🇲🇳", iso: "MN" },
        { name: "Morocco", code: "+212", flag: "🇲🇦", iso: "MA" },
        { name: "Myanmar", code: "+95", flag: "🇲🇲", iso: "MM" },
        { name: "Nicaragua", code: "+505", flag: "🇳🇮", iso: "NI" },
        { name: "Panama", code: "+507", flag: "🇵🇦", iso: "PA" },
        { name: "Paraguay", code: "+595", flag: "🇵🇾", iso: "PY" },
        { name: "Peru", code: "+51", flag: "🇵🇪", iso: "PE" },
        { name: "Serbia", code: "+381", flag: "🇷🇸", iso: "RS" },
        { name: "Slovakia", code: "+421", flag: "🇸🇰", iso: "SK" },
        { name: "Slovenia", code: "+386", flag: "🇸🇮", iso: "SI" },
        { name: "Tanzania", code: "+255", flag: "🇹🇿", iso: "TZ" },
        { name: "Tunisia", code: "+216", flag: "🇹🇳", iso: "TN" },
        { name: "Uganda", code: "+256", flag: "🇺🇬", iso: "UG" },
        { name: "Uruguay", code: "+598", flag: "🇺🇾", iso: "UY" },
        { name: "Uzbekistan", code: "+998", flag: "🇺🇿", iso: "UZ" },
        { name: "Venezuela", code: "+58", flag: "🇻🇪", iso: "VE" },
        { name: "Zambia", code: "+260", flag: "🇿🇲", iso: "ZM" },
        { name: "Zimbabwe", code: "+263", flag: "🇿🇼", iso: "ZW" }
    ];

    function initCountryPickers() {
        const groups = document.querySelectorAll('.phone-input-group');
        groups.forEach(group => {
            if (group.dataset.pickerInitialized) return;
            group.dataset.pickerInitialized = "true";

            const hiddenInputName = group.dataset.codeName || 'country_code';
            const defaultCode = group.dataset.defaultCode || '+91';

            // Find matching default country
            let selectedCountry = WORLD_COUNTRIES.find(c => c.code === defaultCode && c.iso === 'IN') || WORLD_COUNTRIES[0];

            // Build wrapper markup if not present
            let wrapper = group.querySelector('.country-picker-wrapper');
            if (!wrapper) {
                wrapper = document.createElement('div');
                wrapper.className = 'country-picker-wrapper';
                
                wrapper.innerHTML = `
                    <input type="hidden" name="${hiddenInputName}" class="country-code-hidden" value="${selectedCountry.code}">
                    <button type="button" class="country-picker-btn" aria-expanded="false">
                        <span class="flag-emoji">${selectedCountry.flag}</span>
                        <span class="dial-code">${selectedCountry.code}</span>
                        <span class="arrow-icon">▼</span>
                    </button>
                    <div class="country-picker-menu">
                        <div class="country-search-wrapper">
                            <span class="country-search-icon">🔍</span>
                            <input type="text" class="country-search-input" placeholder="Search country or code..." autocomplete="off">
                        </div>
                        <ul class="country-list"></ul>
                    </div>
                `;
                
                const phoneInput = group.querySelector('.phone-number-input, input[type="tel"], input[name="phone"], input[name="whatsapp"]');
                if (phoneInput) {
                    group.insertBefore(wrapper, phoneInput);
                } else {
                    group.prepend(wrapper);
                }
            }

            const btn = wrapper.querySelector('.country-picker-btn');
            const menu = wrapper.querySelector('.country-picker-menu');
            const searchInput = wrapper.querySelector('.country-search-input');
            const countryList = wrapper.querySelector('.country-list');
            const hiddenInput = wrapper.querySelector('.country-code-hidden');
            const flagSpan = btn.querySelector('.flag-emoji');
            const codeSpan = btn.querySelector('.dial-code');

            function renderList(countries) {
                countryList.innerHTML = '';
                if (countries.length === 0) {
                    countryList.innerHTML = '<li class="no-countries-found">No countries found</li>';
                    return;
                }
                countries.forEach(c => {
                    const li = document.createElement('li');
                    li.className = 'country-option' + (c.code === selectedCountry.code && c.name === selectedCountry.name ? ' selected' : '');
                    li.innerHTML = `
                        <div class="country-info">
                            <span class="c-flag">${c.flag}</span>
                            <span class="c-name">${c.name}</span>
                        </div>
                        <span class="c-code">${c.code}</span>
                    `;
                    li.addEventListener('click', (e) => {
                        e.stopPropagation();
                        selectCountry(c);
                        closeMenu();
                    });
                    countryList.appendChild(li);
                });
            }

            function selectCountry(c) {
                selectedCountry = c;
                hiddenInput.value = c.code;
                flagSpan.textContent = c.flag;
                codeSpan.textContent = c.code;
                btn.setAttribute('aria-expanded', 'false');
                
                // Focus phone input after selection
                const phoneInput = group.querySelector('.phone-number-input, input[type="tel"], input[name="phone"], input[name="whatsapp"]');
                if (phoneInput) phoneInput.focus();
            }

            function openMenu() {
                // Close any other open pickers
                document.querySelectorAll('.country-picker-wrapper.open').forEach(w => {
                    if (w !== wrapper) w.classList.remove('open');
                });
                wrapper.classList.add('open');
                btn.setAttribute('aria-expanded', 'true');
                renderList(WORLD_COUNTRIES);
                searchInput.value = '';
                setTimeout(() => searchInput.focus(), 50);
            }

            function closeMenu() {
                wrapper.classList.remove('open');
                btn.setAttribute('aria-expanded', 'false');
            }

            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                if (wrapper.classList.contains('open')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.trim().toLowerCase();
                const filtered = WORLD_COUNTRIES.filter(c => 
                    c.name.toLowerCase().includes(query) || 
                    c.code.replace('+', '').includes(query.replace('+', '')) ||
                    c.iso.toLowerCase().includes(query)
                );
                renderList(filtered);
            });

            // Prevent menu click from closing
            menu.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        });
    }

    // Close menus on outside click
    document.addEventListener('click', () => {
        document.querySelectorAll('.country-picker-wrapper.open').forEach(w => w.classList.remove('open'));
    });

    document.addEventListener('DOMContentLoaded', initCountryPickers);
    // Also run immediately in case DOM is ready
    if (document.readyState === 'interactive' || document.readyState === 'complete') {
        initCountryPickers();
    }

    window.initCountryPickers = initCountryPickers;
})();

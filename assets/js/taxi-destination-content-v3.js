document.addEventListener('DOMContentLoaded', () => {
    const page = new URL(location.href);
    const category = page.searchParams.get('cat') || '';
    const isTaxiContentPage = (location.pathname.endsWith('/tour-category.php') && category.startsWith('taxi')) ||
        (location.pathname.endsWith('/tour-details.php') && (page.searchParams.get('tour') || '').startsWith('taxi'));

    const cityData = {
        Shimla: {
            places:['The Ridge','Mall Road','Christ Church','Jakhoo Temple','Viceregal Lodge','Kufri','Green Valley','Naldehra','Mashobra','Chail'],
            nearby:['Mashobra','Shoghi','Kufri','Junga','Jubbarhatti','Waknaghat','Chail','Kandaghat','Arki','Solan','Barog','Kasauli','Karsog','Narkand','Narkanda','Kotkhai Shimla','Parwanoo','Kalka','Baddi','Kharapathar'],
            tempo:['Kalka','Chandigarh','Panchkula'],
            from:['Nangal','Hamirpur','Paonta Sahib','Kharar','Nalagarh','Manikaran','Narkanda','Bijnor','Chandigarh','Mandi','Manali','Delhi','Kinnaur','Chitkul','Kaza'],
            to:['McLeod Ganj','Kangra','Waknaghat','Junga','Mashobra','Narkanda','Barog']
        },
        Manali: {
            places:['Hadimba Temple','Old Manali','Solang Valley','Atal Tunnel','Sissu','Rohtang Pass','Vashisht','Naggar Castle','Kasol','Manikaran'],
            nearby:['Naggar','Kullu','Solang Valley','Sissu','Koksar','Kasol','Manikaran','Jibhi','Tirthan Valley','Bhuntar'],
            tempo:['Chandigarh','Delhi','Kullu','Bhuntar'],
            from:['Chandigarh','Delhi','Shimla','Dharamshala','Amritsar','Kullu','Kasol','Mandi','Dalhousie','Leh'],
            to:['Kullu','Bhuntar','Kasol','Manikaran','Shimla','Chandigarh','Delhi']
        },
        Dharamshala: {
            places:['McLeod Ganj','Bhagsunag Waterfall','Dalai Lama Temple','Naddi Viewpoint','HPCA Stadium','Norbulingka Institute','Triund'],
            nearby:['McLeod Ganj','Kangra','Palampur','Bir Billing','Baijnath','Dalhousie','Khajjiar','Pathankot','Nurpur'],
            tempo:['Pathankot','Chandigarh','Amritsar'],
            from:['Chandigarh','Delhi','Amritsar','Pathankot','Shimla','Manali','Dalhousie','Palampur'],
            to:['McLeod Ganj','Kangra','Palampur','Bir','Dalhousie','Khajjiar','Shimla']
        },
        Kinnaur: {
            places:['Sangla Valley','Chitkul','Kalpa','Rakcham','Kamru Fort','Nako Lake','Reckong Peo','Sarahan'],
            nearby:['Sangla','Chitkul','Kalpa','Rakcham','Reckong Peo','Sarahan','Nako','Powari','Tapri'],
            tempo:['Shimla','Chandigarh','Kalka'],
            from:['Shimla','Chandigarh','Delhi','Narkanda','Rampur','Manali','Kaza'],
            to:['Sangla','Chitkul','Kalpa','Nako','Sarahan','Shimla','Spiti Valley']
        },
        'Spiti Valley': {
            places:['Kaza','Key Monastery','Tabo Monastery','Dhankar','Hikkim','Komic','Langza','Chicham Bridge','Pin Valley','Chandratal'],
            nearby:['Kaza','Tabo','Dhankar','Hikkim','Komic','Langza','Chicham','Nako','Losar','Chandratal'],
            tempo:['Shimla','Manali','Chandigarh'],
            from:['Shimla','Manali','Chandigarh','Delhi','Kinnaur','Kalpa','Nako'],
            to:['Kaza','Tabo','Key Monastery','Chandratal','Manali','Kinnaur','Shimla']
        }
    };
    const vehicleToggles = [
        ['','All Cabs','fa-car-side'],['Sedan','Sedan','fa-car-side'],['Ertiga','Ertiga / SUV','fa-car'],
        ['Innova Crysta','Innova Crysta','fa-car-rear'],['Tempo Traveller','Tempo Traveller','fa-van-shuttle'],['4x4 SUV','4x4 SUV','fa-truck-pickup']
    ];

    document.querySelectorAll('.hs-taxi-app').forEach(app => {
        if (!app.querySelector('.hs-taxi-vehicle-toggles')) {
            const toggles = document.createElement('div');
            toggles.className = 'hs-taxi-vehicle-toggles';
            toggles.setAttribute('aria-label','Select taxi type');
            toggles.innerHTML = `<div><strong>Select taxi type</strong><small>Update cab results and estimated fare</small></div>${vehicleToggles.map(([value,label,icon],index)=>`<button type="button" data-cab-toggle="${value}" class="${index===0?'active':''}"><i class="fa-solid ${icon}"></i><span>${label}</span><b></b></button>`).join('')}`;
            app.querySelector('.hs-taxi-modes')?.after(toggles);
            toggles.addEventListener('click', event => {
                const button = event.target.closest('[data-cab-toggle]');
                if (!button) return;
                toggles.querySelectorAll('button').forEach(item=>item.classList.toggle('active',item===button));
                const select = app.querySelector('[name="vehicle"]');
                if (select) {
                    select.value = button.dataset.cabToggle;
                    select.dispatchEvent(new Event('change',{bubbles:true}));
                }
            });
        }
        app.addEventListener('click', event => {
            if (!event.target.closest('[data-taxi-mode]')) return;
            queueMicrotask(() => syncVehicle(app));
        });
        app.addEventListener('change', event => {
            if (event.target.matches('[name="vehicle"]')) syncToggle(app,event.target.value);
            if (event.target.matches('[name="source"]') && isTaxiContentPage) renderDestinationContent(app,event.target.value);
        });
        syncVehicle(app);
        if (isTaxiContentPage) renderDestinationContent(app,app.querySelector('[name="source"]')?.value || 'Shimla');
    });

    function syncVehicle(app) {
        const selected = app.querySelector('.hs-taxi-vehicle-toggles button.active')?.dataset.cabToggle || '';
        const select = app.querySelector('[name="vehicle"]');
        if (select && [...select.options].some(option=>option.value===selected)) select.value=selected;
    }
    function syncToggle(app,value) {
        app.querySelectorAll('[data-cab-toggle]').forEach(button=>button.classList.toggle('active',button.dataset.cabToggle===value));
    }
    function renderDestinationContent(app,selectedCity) {
        const city = cityData[selectedCity] ? selectedCity : inferCity(selectedCity);
        const data = cityData[city] || cityData.Shimla;
        let section = app.closest('.hs-taxi-section')?.querySelector('.hs-taxi-destination-content');
        if (!section) {
            section = document.createElement('section');
            section.className = 'hs-taxi-destination-content';
            app.closest('.hs-taxi-section')?.querySelector('.container')?.append(section);
        }
        if (!section) return;
        section.dataset.city = city;
        section.innerHTML = `
            <article class="hs-taxi-city-guide">
                <span>Himachal Stay local cab guide</span>
                <h2>Taxi service in ${city}</h2>
                <p>Book a verified ${city} taxi for local sightseeing, one-way transfers, round trips and multi-day Himachal road journeys. Choose your date and vehicle above to view an estimated fare before sending the booking request.</p>
                <div><h3>Places to visit with a ${city} taxi</h3><p>${sentenceList(data.places)}. Routes can be customised around your pickup time, road conditions and preferred stops.</p></div>
                <div><h3>Online taxi booking in ${city}</h3><p>Select the trip type, pickup and destination, future travel date and cab category. Himachal Stay confirms driver availability, permits, tolls and the final seasonal quotation before payment.</p></div>
            </article>
            <section class="hs-taxi-fares">
                <div><span>Transparent estimates</span><h2>${city} rental cab prices</h2></div>
                <div class="hs-taxi-table-wrap"><table><thead><tr><th>Vehicle</th><th>Suggested use</th><th>Starting fare</th><th>Daily package</th><th></th></tr></thead><tbody>
                    ${fareRows(city)}
                </tbody></table></div>
            </section>
            <section class="hs-taxi-faq"><span>Helpful answers</span><h2>Frequently asked questions about ${city} cab booking</h2><div>
                ${faq(city).map(([question,answer],index)=>`<details ${index===0?'open':''}><summary>${question}</summary><p>${answer}</p></details>`).join('')}
            </div></section>
            <section class="hs-taxi-link-directory">
                ${linkGroup('Other Taxi Services in Nearby Cities',data.nearby.map(place=>`Taxi service in ${place}`),city)}
                ${linkGroup('Hire Tempo Travellers On Rent',data.tempo.map(place=>`Tempo Traveller in ${place}`),city)}
                ${linkGroup(`Cab Services From ${city}`,data.from.map(place=>`${city} to ${place} Cab`),city)}
                ${linkGroup(`Cab Services to ${city}`,data.to.map(place=>`${place} to ${city} Cab`),city)}
            </section>`;
        section.querySelectorAll('[data-taxi-route-link]').forEach(link=>link.addEventListener('click',event=>{
            event.preventDefault();
            const route = link.dataset.taxiRouteLink.split('|');
            app.querySelector('[data-taxi-mode="oneway"]')?.click();
            queueMicrotask(()=>{
                setSelect(app,'source',route[0]);
                setSelect(app,'destination',route[1]);
                app.scrollIntoView({behavior:'smooth',block:'center'});
            });
        }));
        section.querySelectorAll('[data-book-vehicle]').forEach(button=>button.addEventListener('click',()=>{
            const value=button.dataset.bookVehicle;
            app.querySelector(`[data-cab-toggle="${CSS.escape(value)}"]`)?.click();
            app.scrollIntoView({behavior:'smooth',block:'center'});
        }));
    }
    function inferCity(value) {
        if (['Kaza','Tabo','Nako','Chandratal'].includes(value)) return 'Spiti Valley';
        if (['Sangla','Chitkul','Kalpa','Reckong Peo'].includes(value)) return 'Kinnaur';
        if (['McLeod Ganj','Dalhousie','Khajjiar'].includes(value)) return 'Dharamshala';
        if (['Solang Valley','Kasol','Manikaran','Kullu','Sissu'].includes(value)) return 'Manali';
        return 'Shimla';
    }
    function fareRows(city) {
        const rows=[
            ['Sedan','Couples and small families','₹14/km','₹2,000/day'],
            ['Ertiga','Families up to 6 guests','₹18/km','₹3,000/day'],
            ['Innova Crysta','Comfortable family travel','₹22/km','₹5,000/day'],
            ['Tempo Traveller','Groups up to 12 guests','₹28/km','₹5,500/day'],
            ['4x4 SUV','High-altitude and winter routes','₹35/km','₹7,500/day']
        ];
        return rows.map(row=>`<tr><th>${row[0]}</th><td>${row[1]}</td><td>${row[2]}</td><td>${row[3]}</td><td><button type="button" data-book-vehicle="${row[0]}">Select</button></td></tr>`).join('');
    }
    function faq(city) {
        return [
            [`Which taxi types are available in ${city}?`,`Sedan, Ertiga, Innova Crysta, Tempo Traveller and 4x4 SUV options are available subject to the route, weather and date.`],
            [`Can I book a one-way or round-trip cab from ${city}?`,`Yes. Choose One Way or Round Trip above, select both locations and add your pickup and return dates.`],
            [`How is the ${city} taxi price calculated?`,`The estimate uses route distance, trip type, number of days and cab category. Toll, parking, permits and seasonal surcharges are confirmed separately.`],
            [`Can I hire a taxi for ${city} local sightseeing?`,`Yes. Select Local Rental and choose a sightseeing or hourly package. The itinerary can include your preferred nearby attractions.`],
            ['Is advance payment required?','After availability is confirmed, you can reserve with the offered advance option. The remaining balance and payment method appear in your confirmation.'],
            ['Will my online taxi request be confirmed immediately?','Your request is recorded immediately. Our taxi desk verifies the driver and vehicle before sending the final confirmation.']
        ];
    }
    function linkGroup(title,items,city) {
        return `<div><h3>${title}</h3><ul>${items.map(text=>{
            let from=city,to=text.replace(/^.*? in |^Tempo Traveller in /,'').replace(/^.*? to /,'').replace(/ Cab$/,'');
            if (/ to /.test(text)) [from,to]=text.replace(/ Cab$/,'').split(' to ');
            return `<li><a href="#" data-taxi-route-link="${from}|${to}">${text}</a></li>`;
        }).join('')}</ul></div>`;
    }
    function setSelect(app,name,value) {
        const select=app.querySelector(`[name="${name}"]`);
        if (!select) return;
        const option=[...select.options].find(item=>item.value.toLowerCase()===value.toLowerCase());
        if (option) {
            select.value=option.value;
            select.dispatchEvent(new Event('change',{bubbles:true}));
        }
    }
    function sentenceList(items) {
        if (items.length<2) return items[0]||'';
        return `${items.slice(0,-1).join(', ')} and ${items.at(-1)}`;
    }
});

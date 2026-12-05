(function () {
    const business = {
        '@type':['TravelAgency','Organization','LocalBusiness'],
        '@id':'/#organization',
        name:'Himachal Stay',
        url:'/',
        telephone:'+91-9816075319',
        email:'info@himachalstay.in',
        areaServed:{'@type':'State',name:'Himachal Pradesh'}
    };

    window.generateSchema = function generateSchema(pageType, pageData = {}) {
        const url = pageData.url || location.href;
        const price = Number(pageData.discountedPrice || pageData.price || 0);
        const offer = price > 0 ? {
            '@type':'Offer',
            price:String(price),
            priceCurrency:'INR',
            availability:'https://schema.org/InStock',
            validFrom:pageData.validFrom || `${new Date().getFullYear()}-01-01`,
            validThrough:pageData.validThrough || `${new Date().getFullYear()}-12-31`,
            description:pageData.discountedPrice ? 'Discounted travel offer available' : 'Starting price; subject to availability.'
        } : null;
        const typeMap = {
            tour:'TouristTrip',taxi:'Service',hotel:'Hotel',rental:'Product',
            blog:['BlogPosting','Article'],glossary:'DefinedTerm',destination:'TouristDestination'
        };
        const entity = {
            '@type':typeMap[pageType] || 'WebPage',
            '@id':`${url}#main-entity`,
            name:pageData.name || document.title,
            description:pageData.description || '',
            url
        };
        if (offer && ['tour','taxi','hotel','rental'].includes(pageType)) entity.offers = offer;
        const schema = {'@context':'https://schema.org','@graph':[business,entity]};
        if (pageData.inject !== false) {
            let node = document.getElementById('hs-jsonld');
            if (!node) {
                node = document.createElement('script');
                node.id = 'hs-jsonld';
                node.type = 'application/ld+json';
                document.head.append(node);
            }
            node.textContent = JSON.stringify(schema);
        }
        return schema;
    };
})();

var faqFilterModule = (function() {
    var faqFilterInitialized = false;
    
    function initFaqFilter() {
        var faqItems = document.querySelectorAll('.faq-item');
        var faqWrapper = document.querySelector('.fp-faq-wrapper');
        var expandBtn = document.querySelector('.fp-tr-expand-faq-list');
        var categoryItems = document.querySelectorAll('.fp-filter-cat-items .item:not(.fp-tr-expand-faq-list)');
        
        // Pradžioje "All Categories" aktyvus
        if (expandBtn) {
            expandBtn.classList.add('active');
        }
        
        // Visos žinutės matomos pradžioje
        showAllFaqs();
        
        // Atjungiame ankstesnius event listener'ius
        var oldItems = document.querySelectorAll('.fp-filter-cat-items .item');
        oldItems.forEach(function(item) {
            var newItem = item.cloneNode(true);
            item.parentNode.replaceChild(newItem, item);
        });
        
        // Pridedame event listener'ius visiems filtravimo elementams
        document.querySelectorAll('.fp-filter-cat-items .item').forEach(function(item) {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Pašaliname aktyvias klases nuo visų
                document.querySelectorAll('.fp-filter-cat-items .item').forEach(function(el) {
                    el.classList.remove('active');
                });
                
                // Pridedame aktyvią klasę pasirinktam elementui
                this.classList.add('active');
                
                // Jei paspaustas "All Categories"
                if (this.classList.contains('fp-tr-expand-faq-list')) {
                    // Rodome visas žinutes
                    showAllFaqs();
                } else {
                    // Filtruojame žinutes pagal kategoriją
                    filterByCategory(this.textContent.trim());
                }
            });
        });
        
        // Horizontalaus slinkimo mygtukai
        var arrowPrev = document.querySelector('.fp-arrow-prev');
        var arrowNext = document.querySelector('.fp-arrow-next');
        var filterCat = document.querySelector('.fp-filter-cat');
        
        if (arrowPrev && arrowNext && filterCat) {
            arrowPrev.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                filterCat.scrollBy({ left: -200, behavior: 'smooth' });
            });
            
            arrowNext.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                filterCat.scrollBy({ left: 200, behavior: 'smooth' });
            });
        }
        
        // Filtruoja žinutes pagal kategoriją
        function filterByCategory(categoryName) {
            if (!categoryName || !faqItems.length || !faqWrapper) return;
            
            // Rodome užkrovimo indikatorių
            faqWrapper.classList.add('loading');
            
            // Pašaliname pranešimą, jei toks buvo
            removeNoFaqsMessage();
            
            // Paslepiame visas žinutes
            faqItems.forEach(function(item) {
                item.style.display = 'none';
            });
            
            var xhr = new XMLHttpRequest();
            var formData = new FormData();
            formData.append('action', 'get_faqs_by_category');
            formData.append('category', categoryName);
            formData.append('nonce', wpAjax.nonce);
            
            xhr.open('POST', wpAjax.ajaxurl, true);
            
            xhr.onload = function() {
                faqWrapper.classList.remove('loading');
                
                if (xhr.status === 200) {
                    try {
                        var response = JSON.parse(xhr.responseText);
                        
                        if (response.success && response.data) {
                            var postIds = response.data;
                            var visibleCount = 0;
                            
                            // Rodome tik tuos elementus, kurių ID yra atsakyme
                            faqItems.forEach(function(item) {
                                var postId = parseInt(item.getAttribute('data-post-id'));
                                if (postIds.includes(postId)) {
                                    item.style.display = 'block';
                                    visibleCount++;
                                }
                            });
                            
                            if (visibleCount === 0) {
                                showNoFaqsMessage();
                            } else {
                                resetAccordions();
                            }
                        } else {
                            showNoFaqsMessage();
                        }
                    } catch (e) {
                        showNoFaqsMessage();
                    }
                } else {
                    showNoFaqsMessage();
                }
            };
            
            xhr.onerror = function() {
                faqWrapper.classList.remove('loading');
                showNoFaqsMessage();
            };
            
            xhr.send(formData);
        }
        
        // Rodome visas žinutes
        function showAllFaqs() {
            // Pašaliname pranešimą
            removeNoFaqsMessage();
            
            // Rodome visas žinutes
            faqItems.forEach(function(item) {
                item.style.display = 'block';
            });
            
            // Atstatiname acordionus
            resetAccordions();
        }
        
        // Atstatiname acordionus į pradinę būseną
        function resetAccordions() {
            // Uždarome visus acordionus
            var openAccordions = document.querySelectorAll('.accordion__intro.is-collapsed');
            openAccordions.forEach(function(accordion) {
                accordion.classList.remove('is-collapsed');
                var contentContainer = accordion.nextElementSibling;
                if (contentContainer && contentContainer.hasAttribute('data-accordion')) {
                    contentContainer.style.display = 'none';
                }
            });
            
            // Atidarome pirmą matomą acordioną
            var firstVisible = null;
            for (var i = 0; i < faqItems.length; i++) {
                if (getComputedStyle(faqItems[i]).display !== 'none') {
                    firstVisible = faqItems[i].querySelector('.accordion__intro');
                    break;
                }
            }
            
            if (firstVisible) {
                firstVisible.classList.add('is-collapsed');
                var contentContainer = firstVisible.nextElementSibling;
                if (contentContainer && contentContainer.hasAttribute('data-accordion')) {
                    contentContainer.style.display = 'block';
                }
            }
        }
        
        function showNoFaqsMessage() {
            if (!faqWrapper) return;
            
            removeNoFaqsMessage();
            
            var message = document.createElement('p');
            message.className = 'no-faqs-message';
            message.textContent = 'Šioje kategorijoje klausimų nerasta.';
            faqWrapper.appendChild(message);
        }
        
        // Pašaliname pranešimą
        function removeNoFaqsMessage() {
            var message = document.querySelector('.no-faqs-message');
            if (message) {
                message.remove();
            }
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        if (faqFilterInitialized) return;
        
        if (document.querySelector('.fp-faq-wrapper') && document.querySelector('.fp-filter-cat-items')) {
            initFaqFilter();
            faqFilterInitialized = true;
        }
    });
    
    setTimeout(function watchForFaqFilter() {
        if (!faqFilterInitialized && document.querySelector('.fp-faq-wrapper') && document.querySelector('.fp-filter-cat-items')) {
            initFaqFilter();
            faqFilterInitialized = true;
        } else if (!faqFilterInitialized) {
            setTimeout(watchForFaqFilter, 500);
        }
    }, 500);
    
    return {};
})();
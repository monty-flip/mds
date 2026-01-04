// Global variables and functions
let swiperInstance = null;
let isExpanded = false;
let clickedItems = new Set();
const maxVisibleItems = 1   ;

// Function to show a nice notification
function showNotification(message, type = 'info', duration = 3000) {
    // Remove any existing notifications first
    const existingNotification = document.querySelector('.fp-notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fp-notification fp-notification-${type}`;
    notification.textContent = message;
    
    // Add to document
    document.body.appendChild(notification);
    
    // Trigger animation (fade in)
    setTimeout(() => {
        notification.classList.add('visible');
    }, 10);
    
    // Automatically remove after duration
    setTimeout(() => {
        notification.classList.remove('visible');
        setTimeout(() => {
            notification.remove();
        }, 300); // Wait for fade out animation to complete
    }, duration);
    
    return notification;
}

// Function to handle expand arrow click (next arrow)
function handleNextArrowClick() {

    if (!swiperInstance) return;
    
    const totalSlides = swiperInstance.slides.length;
    
    // If we have more slides than what's visible
    if (totalSlides > maxVisibleItems) {
        // Hide the next arrow when sliding to show more items
        document.querySelector('.fp-arrow-wrap.fp-arrow-next').style.display = 'none';
        // Show the prev arrow
        document.querySelector('.fp-arrow-wrap.fp-arrow-prev').style.display = '';
        isExpanded = true;
        
        // Smooth scrolling to the next set of items
        swiperInstance.params.speed = 600; // Set animation speed
        swiperInstance.slideTo(maxVisibleItems, 600, true);
    }
}

// Function to handle prev arrow click
function handlePrevArrowClick() {
    if (!swiperInstance) return;
    
    // Show the next arrow
    const nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
    const prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
    
    if (nextArrow) nextArrow.style.display = '';
    
    // Remove active class from prev arrow
    if (prevArrow) {
        prevArrow.style.display = 'none';
        prevArrow.classList.remove('active');
    }
    
    isExpanded = false;
    
    // Smooth scrolling to the beginning
    swiperInstance.params.speed = 600; // Set animation speed
    swiperInstance.slideTo(0, 600, true);
}

// Track the current view state
let currentViewState = 'featured'; // 'featured', 'all', or 'active-only'

// Function to handle "Explore all categories" click
function handleExploreAllClick() {
    const expandList = document.querySelector('.fp-tr-expand-list');
    if (!expandList) return;
    
    // Get the text element directly
    const linkText = expandList.querySelector('.expand-text');
    
    // Basic toggle between featured and all categories
    if (currentViewState === 'featured') {
        // Log active categories before expanding
        console.log('Active categories before expanding:', 
            [...clickedItems].map(item => ({
                text: item.textContent.trim(),
                slug: item.dataset.categorySlug
            }))
        );
        
        // Immediately update text before AJAX call
        if (linkText) {
            linkText.textContent = 'Minimize';
        }
        
        // Mark as active right away
        expandList.classList.add('active');
        
        // Change from featured to all categories view
        fetchAllCategories().then(categories => {
            replaceSliderWithAllCategories(categories);
            currentViewState = 'all';
            
            // Ensure text is still "Minimize" after rendering
            setTimeout(() => {
                const updatedLinkText = document.querySelector('.fp-tr-expand-list .expand-text');
                if (updatedLinkText) {
                    updatedLinkText.textContent = 'Minimize';
                }
            }, 50);
        });
    } 
    else if (currentViewState === 'active-only') {
        // If in active-only view, go back to all categories
        
        // Update text immediately
        if (linkText) {
            linkText.textContent = 'Minimize';
        }
        
        // Mark as active right away
        expandList.classList.add('active');
        
        // Important: Change state before DOM manipulation
        currentViewState = 'all';
        
        // Store the currently active items for restoration later
        const activeItemsInfo = [...clickedItems].map(item => ({
            text: item.textContent.trim(),
            id: item.dataset.categoryId || '',
            slug: item.dataset.categorySlug || ''
        }));
        
        console.log('Active items info before going to all view:', activeItemsInfo);
        
        // Create temporary loading state to prevent empty container
        const filterCat = document.querySelector('.fp-filter-cat');
        if (filterCat) {
            // Don't clear the container until we have data
            // Instead, add a loading indicator
            const tempLoadingDiv = document.createElement('div');
            tempLoadingDiv.textContent = 'Loading categories...';
            tempLoadingDiv.style.padding = '10px';
            tempLoadingDiv.style.textAlign = 'center';
            
            // Remove the Clear Filter button if it exists
            const clearFilterBtn = document.querySelector('.fp-clear-filter');
            if (clearFilterBtn) {
                clearFilterBtn.remove();
            }
            
            // Wait for categories to load before clearing
            fetchAllCategories().then(categories => {
                // If we have categories, replace the slider with all categories
                if (categories && categories.length > 0) {
                    replaceSliderWithAllCategories(categories);
                    
                    // Double-check text after rendering
                    setTimeout(() => {
                        const updatedLinkText = document.querySelector('.fp-tr-expand-list .expand-text');
                        if (updatedLinkText) {
                            updatedLinkText.textContent = 'Minimize';
                        }
                    }, 50);
                } else {
                    // If fetch fails, restore original view
                    restoreOriginalSlider();
                    console.error('Failed to fetch categories, restoring original view');
                }
            }).catch(error => {
                console.error('Error fetching categories:', error);
                restoreOriginalSlider();
            });
        }
    }
    else {
        // Change text immediately back to "Explore all categories"
        if (linkText) {
            linkText.textContent = 'Explore all categories';
        }
        
        // Remove active class immediately
        expandList.classList.remove('active');
        
        // Log active items before minimizing
        console.log('Active items before minimizing:', 
            [...clickedItems].map(item => ({
                text: item.textContent.trim(),
                slug: item.dataset.categorySlug
            }))
        );
        
        // Check if we have active categories
        if (clickedItems.size > 0) {
            // Show only active categories without Swiper
            showActiveOnlyCategories();
            
            // Create Clear Filter button
            createClearFilterButton();
            
            // Update view state
            currentViewState = 'active-only';
        } else {
            // Change back to featured categories view
            restoreOriginalSlider();
            currentViewState = 'featured';
        }
    }
}

// Function to show only active categories
function showActiveOnlyCategories() {
    const filterCat = document.querySelector('.fp-filter-cat');
    if (!filterCat) return;
    
    // Log active categories before showing active-only view
    console.log('Active categories before showing active-only view:', 
        [...clickedItems].map(item => ({
            text: item.textContent.trim(),
            slug: item.dataset.categorySlug
        }))
    );
    
    // First, destroy Swiper if it exists
    if (swiperInstance) {
        swiperInstance.destroy(true, true);
        swiperInstance = null;
    }
    
    // Hide navigation arrows when in active-only view
    const nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
    const prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
    if (nextArrow) nextArrow.style.display = 'none';
    if (prevArrow) prevArrow.style.display = 'none';
    
    // Create a flex container for active categories
    const container = document.createElement('div');
    container.className = 'fp-all-categories-grid';
    
    // Add the expand list element first
    const expandList = document.querySelector('.fp-tr-expand-list');
    if (expandList) {
        const expandListClone = expandList.cloneNode(true);
        
        // Make sure text is correct
        const expandText = expandListClone.querySelector('.expand-text');
        if (expandText) {
            expandText.textContent = 'Explore all categories';
        }
        
        // Remove active class
        expandListClone.classList.remove('active');
        
        // Add click handler
        expandListClone.addEventListener('click', handleExploreAllClick);
        container.appendChild(expandListClone);
    }
    
    // Store currently active items (save a copy)
    const activeItemsArray = [...clickedItems];
    activeItemsArray.sort((a, b) => a.textContent.trim().localeCompare(b.textContent.trim()));
    
    // Temporarily store item data
    const activeItemInfos = activeItemsArray.map(item => ({
        text: item.textContent.trim(),
        id: item.dataset.categoryId || '',
        slug: item.dataset.categorySlug || ''
    }));
    
    console.log('Active item infos in active-only view:', activeItemInfos);
    
    // Rebuild the clickedItems set
    clickedItems.clear();
    
    // Add active items with their click handlers
    activeItemsArray.forEach(item => {
        // Clone each item
        const clone = item.cloneNode(true);
        clone.className = 'item active';
        
        // Ensure slug is properly set
        if (!clone.dataset.categorySlug && item.dataset.categorySlug) {
            clone.dataset.categorySlug = item.dataset.categorySlug;
            console.log(`Set slug for ${clone.textContent.trim()} to ${clone.dataset.categorySlug}`);
        }
        
        // Add click handler
        clone.addEventListener('click', function() {
            console.log(`Clicked active item in active-only view: ${this.textContent.trim()} with slug: ${this.dataset.categorySlug}`);
            this.classList.remove('active');
            clickedItems.delete(this);
            filterPosts();
            
            // If no active items remain, go back to featured view
            if (clickedItems.size === 0) {
                const clearFilter = document.querySelector('.fp-clear-filter');
                if (clearFilter) {
                    clearFilter.click();
                } else {
                    const expandListElement = document.querySelector('.fp-tr-expand-list');
                    if (expandListElement) {
                        currentViewState = 'all'; // Force transition to featured
                        expandListElement.click();
                    }
                }
            } else {
                // Reorder the active items
                setTimeout(() => {
                    reorderActiveOnlyGrid();
                }, 50);
            }
        });
        
        // Add to clicked items and container
        clickedItems.add(clone);
        container.appendChild(clone);
    });
    
    // Clear the filter cat and add the container
    filterCat.innerHTML = '';
    filterCat.appendChild(container);
    
    // Debug output of clickedItems
    console.log('clickedItems after active-only view setup:', 
        [...clickedItems].map(item => ({
            text: item.textContent.trim(),
            slug: item.dataset.categorySlug
        }))
    );
}

// Function to reorder the grid in active-only mode
function reorderActiveOnlyGrid() {
    const container = document.querySelector('.fp-all-categories-grid');
    if (!container) return;
    
    // Get the expandList element
    const expandListItem = container.querySelector('.fp-tr-expand-list');
    
    // Get active items
    const activeItems = Array.from(container.querySelectorAll('.item.active')).filter(
        item => !item.classList.contains('fp-tr-expand-list')
    );
    
    // Sort active items alphabetically
    activeItems.sort((a, b) => a.textContent.trim().localeCompare(b.textContent.trim()));
    
    // Store the clicked items data before clearing
    const tempClickedItemsData = [...clickedItems].map(item => ({
        text: item.textContent.trim(),
        id: item.dataset.categoryId || '',
        slug: item.dataset.categorySlug || ''
    }));
    
    // Temporarily store the clicked items
    clickedItems.clear();
    
    // Clear the container but keep the expandList
    if (expandListItem) {
        container.innerHTML = '';
        container.appendChild(expandListItem);
    } else {
        container.innerHTML = '';
    }
    
    // Get the clear filter button if it exists
    const clearFilterBtn = document.querySelector('.fp-clear-filter');
    if (clearFilterBtn) {
        container.appendChild(clearFilterBtn);
    }
    
    // Add active items with their click handlers
    activeItems.forEach(item => {
        // Find matching data from the stored items
        const itemData = tempClickedItemsData.find(data => data.text === item.textContent.trim());
        
        // Clone each item
        const clone = item.cloneNode(true);
        clone.className = 'item active';
        
        // Ensure we maintain the slug data
        if (itemData && itemData.slug) {
            clone.dataset.categorySlug = itemData.slug;
            console.log(`Preserved slug for ${clone.textContent.trim()}: ${clone.dataset.categorySlug}`);
        }
        
        // Add click handler
        clone.addEventListener('click', function() {
            console.log(`Clicked active item after reordering: ${this.textContent.trim()} with slug: ${this.dataset.categorySlug}`);
            this.classList.remove('active');
            clickedItems.delete(this);
            filterPosts();
            
            // If no active items remain, go back to featured view
            if (clickedItems.size === 0) {
                const clearFilter = document.querySelector('.fp-clear-filter');
                if (clearFilter) {
                    clearFilter.click();
                } else {
                    const expandListElement = document.querySelector('.fp-tr-expand-list');
                    if (expandListElement) {
                        currentViewState = 'all'; // Force transition to featured
                        expandListElement.click();
                    }
                }
            } else {
                // Reorder the active items
                setTimeout(() => {
                    reorderActiveOnlyGrid();
                }, 50);
            }
        });
        
        // Add to clicked items and container
        clickedItems.add(clone);
        container.appendChild(clone);
    });
    
    // Debug output after reordering
    console.log('clickedItems after reordering active-only grid:', 
        [...clickedItems].map(item => ({
            text: item.textContent.trim(),
            slug: item.dataset.categorySlug
        }))
    );
}

// Function to create the Clear Filter button
function createClearFilterButton() {
    // Remove existing clear filter button if it exists
    const existingBtn = document.querySelector('.fp-clear-filter');
    if (existingBtn) {
        existingBtn.remove();
    }
    
    // Create the Clear Filter button
    const clearFilterBtn = document.createElement('div');
    clearFilterBtn.className = 'fp-clear-filter';
    clearFilterBtn.textContent = 'Clear Filter';
    
    // Add click handler
    clearFilterBtn.addEventListener('click', function() {
        // COMPLETE STATE RESET
        
        // 1. Reset the clicked items
        clickedItems = new Set(); // Complete replacement
        
        // 2. Reset view state
        currentViewState = 'featured';
        
        // 3. Reset DOM structure to original state (clean slate approach)
        const filterCat = document.querySelector('.fp-filter-cat');
        if (filterCat) {
            // Clear completely
            filterCat.innerHTML = '';
            
            // Create new items container
            const itemsContainer = document.createElement('div');
            itemsContainer.className = 'fp-filter-cat-items';
            
            // Clone original slides without any active classes
            if (originalSlides && originalSlides.length > 0) {
                // Create swiper container
                const swiperContainer = document.createElement('div');
                swiperContainer.className = 'swiper';
                
                // Create wrapper
                const wrapper = document.createElement('div');
                wrapper.className = 'swiper-wrapper';
                
                // Add all original slides but remove any active classes
                originalSlides.forEach(slide => {
                    const newSlide = slide.cloneNode(true);
                    
                    // Find and reset any active items
                    const activeItem = newSlide.querySelector('.item.active');
                    if (activeItem) {
                        activeItem.classList.remove('active');
                    }
                    
                    wrapper.appendChild(newSlide);
                });
                
                // Assemble DOM
                swiperContainer.appendChild(wrapper);
                filterCat.appendChild(swiperContainer);
                
                // Initialize Swiper
                if (swiperInstance) {
                    swiperInstance.destroy(true, true);
                }
                
                swiperInstance = new Swiper(swiperContainer, {
                    slidesPerView: 'auto',
                    slidesPerGroup: 1,
                    spaceBetween: 8,
                    freeMode: true,
                    allowTouchMove: false,
                    enabled: true,
                    watchOverflow: true,
                    preventClicksPropagation: false,
                    preventClicks: false,
                    slideToClickedSlide: false,
                    speed: 600,
                    effect: 'slide',
                    simulateTouch: false,
                    shortSwipes: false,
                    longSwipes: false,
                    followFinger: false,
                    allowSlidePrev: true,
                    allowSlideNext: true
                });
                
                // Reset to first position
                swiperInstance.slideTo(0, 0);
                
                // Update expand list text
                const expandListElement = filterCat.querySelector('.fp-tr-expand-list');
                if (expandListElement) {
                    const linkText = expandListElement.querySelector('.expand-text');
                    if (linkText) {
                        linkText.textContent = 'Explore all categories';
                    }
                    expandListElement.classList.remove('active');
                    
                    // Very important: Re-attach click handler to the expand list
                    expandListElement.addEventListener('click', handleExploreAllClick);
                }
                
                // Reset arrow visibility
                const nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
                const prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
                
                if (nextArrow) {
                    nextArrow.style.display = '';
                    // Re-attach click handler
                    nextArrow.addEventListener('click', handleNextArrowClick);
                }
                
                if (prevArrow) {
                    prevArrow.style.display = 'none';
                    prevArrow.classList.remove('active');
                    // Re-attach click handler
                    prevArrow.addEventListener('click', handlePrevArrowClick);
                }
                
                // Set up slide change listener
                swiperInstance.on('slideChange', () => {
                    isExpanded = swiperInstance.activeIndex !== 0;
                    
                    if (swiperInstance.activeIndex === 0) {
                        if (prevArrow) {
                            prevArrow.style.display = 'none';
                            prevArrow.classList.remove('active');
                        }
                        if (nextArrow) nextArrow.style.display = '';
                    } else {
                        if (prevArrow) {
                            prevArrow.style.display = '';
                            prevArrow.classList.add('active');
                        }
                        if (nextArrow) nextArrow.style.display = 'none';
                    }
                });
            }
        }
        
        // 4. Reset post list to unfiltered state
        const postsContainer = document.querySelector('.fp-sec-home .fp-loop-posts');
        if (postsContainer) {
            postsContainer.classList.add('loading');
            
            const data = new FormData();
            data.append('action', 'filter_posts_by_category');
            data.append('categories', JSON.stringify([]));
            
            fetch(categoryFilterData.ajaxurl, {
                method: 'POST',
                body: data
            })
            .then(response => response.json())
            .then(data => {
                if (postsContainer && data.success) {
                    setTimeout(() => {
                        // Create a temporary div to parse the returned HTML
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.data;
                        
                        const returnedContainer = tempDiv.querySelector('.fp-loop-posts-wrapper .fp-loop-posts');
                        
                        // Update posts container with new content
                        postsContainer.innerHTML = returnedContainer 
                            ? returnedContainer.innerHTML 
                            : data.data;
                        
                        // Create and append the loading overlay
                        const loadingOverlay = document.createElement('div');
                        loadingOverlay.className = 'loading-overlay';
                        
                        const spinner = document.createElement('div');
                        spinner.className = 'loading-spinner';
                        
                        spinner.appendChild(document.createElement('div'));
                        spinner.appendChild(document.createElement('div'));
                        loadingOverlay.appendChild(spinner);
                        
                        postsContainer.appendChild(loadingOverlay);
                        postsContainer.classList.remove('loading');
                    }, 300);
                }
            })
            .catch(error => {
                console.error('Error filtering posts:', error);
                postsContainer.classList.remove('loading');
            });
        }
        
        // Also remove any existing Clear Filter button from the wrap inner
        const filterWrapInner = document.querySelector('.fp-filter-cat-wrap-innner') || 
                              document.querySelector('.fp-filter-cat-wrap-inner');
        if (filterWrapInner) {
            const oldClearBtn = filterWrapInner.querySelector('.fp-clear-filter');
            if (oldClearBtn) {
                oldClearBtn.remove();
            }
        }
        
        // 5. Finally, remove this button
        this.remove();
    });
    
    // Find the fp-filter-cat-wrap-inner container (check both spellings) and add the button at the end
    const filterWrapInner = document.querySelector('.fp-filter-cat-wrap-innner') || 
                          document.querySelector('.fp-filter-cat-wrap-inner');
    
    if (filterWrapInner) {
        filterWrapInner.appendChild(clearFilterBtn);
    } else {
        // Fallback to the old container if the wrap inner isn't found
        const container = document.querySelector('.fp-all-categories-grid');
        if (container) {
            container.appendChild(clearFilterBtn);
        }
    }
}

// Function to fetch all categories (featured and non-featured)
function fetchAllCategories() {
    return new Promise((resolve) => {
        try {
            // Check if categoryFilterData is defined and has ajaxurl property
            if (typeof categoryFilterData !== 'undefined' && categoryFilterData.ajaxurl) {
                const data = new FormData();
                data.append('action', 'get_all_categories');
                
                fetch(categoryFilterData.ajaxurl, {
                    method: 'POST',
                    body: data
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Server returned status ' + response.status);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.data && Array.isArray(data.data.categories)) {
                        console.log('Successfully fetched all categories:', data.data.categories);
                        resolve(data.data.categories);
                    } else {
                        console.warn('Invalid response format from server:', data);
                        throw new Error('Invalid response format');
                    }
                })
                .catch(error => {
                    console.error('AJAX request failed:', error);
                    // Return empty array if request fails
                    resolve([]);
                });
            } else {
                console.warn('categoryFilterData or ajaxurl not defined');
                // Return empty array if categoryFilterData is not available
                resolve([]);
            }
        } catch (error) {
            console.error('Error in fetchAllCategories:', error);
            // Return empty array on any errors
            resolve([]);
        }
    });
}

// Store original slides to restore them later
let originalSlides = [];

// Function to replace the slider with all categories
function replaceSliderWithAllCategories(categories) {
    // Ensure we have categories to display
    if (!categories || categories.length === 0) {
        console.error('No categories to display');
        return;
    }
    
    console.log('Replacing slider with categories:', categories);
    
    // Store original slides for later restoration if needed
    if (document.querySelectorAll('.swiper-slide').length > 0) {
        originalSlides = Array.from(document.querySelectorAll('.swiper-slide')).map(slide => slide.cloneNode(true));
    }
    
    // Store active items for later use
    const activeItemsArray = [...clickedItems];
    
    // Store active slugs for debugging
    const activeItemSlugs = activeItemsArray.map(item => item.dataset.categorySlug).filter(Boolean);
    console.log('Active category slugs:', activeItemSlugs);
    
    // Sort categories alphabetically
    const sortedCategories = categories.sort((a, b) => a.name.localeCompare(b.name));
    
    // Get reference to arrows and hide them
    const nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
    const prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
    if (nextArrow) nextArrow.style.display = 'none';
    if (prevArrow) prevArrow.style.display = 'none';
    
    // Get the filter cat container
    const filterCat = document.querySelector('.fp-filter-cat');
    if (!filterCat) return;
    
    // Temporarily destroy Swiper to remove its event listeners and constraints
    if (swiperInstance) {
        swiperInstance.destroy(true, true);
        swiperInstance = null;
    }
    
    // Store active items info including slugs
    const activeItemInfos = activeItemsArray.map(item => ({
        text: item.textContent.trim(),
        id: item.dataset.categoryId || '',
        slug: item.dataset.categorySlug || ''
    })).sort((a, b) => a.text.localeCompare(b.text)); // Sort alphabetically
    
    console.log('Active item infos:', activeItemInfos);
    
    // Find matching categories for active items to ensure we have their IDs and slugs
    activeItemInfos.forEach(activeInfo => {
        const matchingCategory = categories.find(cat => 
            cat.name === activeInfo.text || 
            (activeInfo.id && cat.id === parseInt(activeInfo.id, 10))
        );
        
        if (matchingCategory) {
            activeInfo.id = matchingCategory.id;
            activeInfo.slug = matchingCategory.slug;
            console.log(`Matched active category: ${activeInfo.text} with slug: ${activeInfo.slug}`);
        }
    });
    
    // Clear the clickedItems set (we'll rebuild it)
    clickedItems.clear();
    
    // Create flex container for all categories
    const allCategoriesContainer = document.createElement('div');
    allCategoriesContainer.className = 'fp-all-categories-grid';
    allCategoriesContainer.style.display = 'flex';
    allCategoriesContainer.style.flexWrap = 'wrap';
    
    // Create a list of all items in order
    const orderedItems = [];
    
    // 1. First: We need a placeholder for the expand list button
    const expandListPlaceholder = { isExpandList: true };
    orderedItems.push(expandListPlaceholder);
    
    // 2. Second: Active items sorted alphabetically
    activeItemInfos.forEach(info => {
        orderedItems.push({
            isActive: true,
            text: info.text,
            id: info.id,
            slug: info.slug
        });
    });
    
    // 3. Third: Non-active items sorted alphabetically
    const activeItemTexts = activeItemInfos.map(info => info.text);
    
    sortedCategories
        .filter(category => !activeItemTexts.includes(category.name))
        .forEach(category => {
            orderedItems.push({
                isActive: false,
                text: category.name,
                id: category.id,
                slug: category.slug
            });
        });
    
    // Now create actual DOM elements in the correct order
    orderedItems.forEach(item => {
        if (item.isExpandList) {
            // Add the expand list element
            const expandList = document.querySelector('.fp-tr-expand-list');
            if (expandList) {
                const expandListClone = expandList.cloneNode(true);
                allCategoriesContainer.appendChild(expandListClone);
                
                // Re-attach the click handler
                expandListClone.addEventListener('click', handleExploreAllClick);
            }
        } else {
            // Create regular category item
            const newItem = document.createElement('div');
            newItem.className = 'item' + (item.isActive ? ' active' : '');
            newItem.textContent = item.text;
            newItem.dataset.categoryId = item.id;
            newItem.dataset.categorySlug = item.slug;
            
            // Debug output
            if (item.isActive) {
                console.log(`Created active item: ${item.text} with slug: ${item.slug}`);
            }
            
            if (item.isActive) {
                // Add click handler for active items
                newItem.addEventListener('click', function() {
                    console.log(`Clicked active item: ${this.textContent.trim()} with slug: ${this.dataset.categorySlug}`);
                    this.classList.remove('active');
                    clickedItems.delete(this);
                    
                    // Important: Don't revert to featured mode when unselecting items in all view
                    // Only reorder as needed, but stay in current view (all)
                    reorderCategoryGrid();
                    
                    // Still filter posts based on selection
                    filterPosts();
                });
                
                // Add to clicked items
                clickedItems.add(newItem);
            } else {
                // Add click handler for non-active items
                newItem.addEventListener('click', function() {
                    console.log(`Clicked inactive item: ${this.textContent.trim()} with slug: ${this.dataset.categorySlug}`);
                    
                    // Check if we're at the limit
                    if (clickedItems.size >= 4) {
                        // CHANGED: Replace alert with notification
                        showNotification('You can only select up to 4 categories', 'warning');
                        return;
                    }
                    
                    // Add active class
                    this.classList.add('active');
                    clickedItems.add(this);
                    
                    // Reorder the entire grid
                    reorderCategoryGrid();
                    
                    // Trigger filtering
                    filterPosts();
                });
            }
            
            allCategoriesContainer.appendChild(newItem);
        }
    });
    
    // Replace the entire filter cat content with our new layout
    filterCat.innerHTML = '';
    filterCat.appendChild(allCategoriesContainer);
    
    // Debug output of clickedItems
    console.log('clickedItems after replacement:', 
        [...clickedItems].map(item => ({
            text: item.textContent.trim(),
            slug: item.dataset.categorySlug
        }))
    );
}

// Function to reorder the category grid after selection changes
function reorderCategoryGrid() {
    const container = document.querySelector('.fp-all-categories-grid');
    if (!container) return;
    
    // Get references to all items before we manipulate the DOM
    const expandListItem = container.querySelector('.fp-tr-expand-list');
    
    // Only get items that are NOT the expand list
    const activeItems = Array.from(container.querySelectorAll('.item.active')).filter(
        item => !item.classList.contains('fp-tr-expand-list')
    );
    
    const inactiveItems = Array.from(container.querySelectorAll('.item:not(.active)')).filter(
        item => !item.classList.contains('fp-tr-expand-list')
    );
    
    // Sort both arrays alphabetically
    activeItems.sort((a, b) => a.textContent.trim().localeCompare(b.textContent.trim()));
    inactiveItems.sort((a, b) => a.textContent.trim().localeCompare(b.textContent.trim()));
    
    // Store active items info before clearing
    const activeItemInfos = activeItems.map(item => ({
        text: item.textContent.trim(),
        id: item.dataset.categoryId || '',
        slug: item.dataset.categorySlug || ''
    }));
    
    // Debug log active items
    console.log('Active items before reordering:', activeItemInfos);
    
    // Empty the clickedItems set and rebuild it
    clickedItems.clear();
    
    // Clear the container but preserve the expand list element
    if (expandListItem) {
        // Keep expand list but remove everything else
        container.innerHTML = '';
        container.appendChild(expandListItem);
    } else {
        container.innerHTML = '';
    }
    
    // Then add active items
    activeItems.forEach(item => {
        // Clone each item to preserve its properties
        const clone = item.cloneNode(true);
        clone.className = 'item active'; // Ensure it has the active class
        
        // Re-add click handler for active items
        clone.addEventListener('click', function() {
            console.log(`Clicked active item during reordering: ${this.textContent.trim()} with slug: ${this.dataset.categorySlug}`);
            this.classList.remove('active');
            clickedItems.delete(this);
            filterPosts();
            
            // Only reorder the grid - don't go back to featured mode when in all view
            setTimeout(() => {
                reorderCategoryGrid();
            }, 50);
        });
        
        // Add to clicked items
        clickedItems.add(clone);
        
        // Add to container
        container.appendChild(clone);
    });
    
    // Finally add inactive items
    inactiveItems.forEach(item => {
        // Clone each item to preserve its properties
        const clone = item.cloneNode(true);
        clone.className = 'item'; // Ensure it doesn't have the active class
        
        // Re-add click handler for non-active items
        clone.addEventListener('click', function() {
            console.log(`Clicked inactive item during reordering: ${this.textContent.trim()} with slug: ${this.dataset.categorySlug}`);
            
            if (clickedItems.size >= 4) {
                // CHANGED: Replace alert with notification
                showNotification('You can only select up to 4 categories', 'warning');
                return;
            }
            
            this.classList.add('active');
            clickedItems.add(this);
            filterPosts();
            
            // Reorder the grid after a brief delay to ensure DOM is stable
            setTimeout(() => {
                reorderCategoryGrid();
            }, 50);
        });
        
        // Add to container
        container.appendChild(clone);
    });
    
    // Debug output of clickedItems after reordering
    console.log('clickedItems after reordering:', 
        [...clickedItems].map(item => ({
            text: item.textContent.trim(),
            slug: item.dataset.categorySlug
        }))
    );
}

// Function to restore the original slider with only featured categories
function restoreOriginalSlider() {
    if (originalSlides.length === 0) return;
    
    // Get the filter cat container
    const filterCat = document.querySelector('.fp-filter-cat');
    if (!filterCat) return;
    
    // Get the container of the filter-cat-wrap-inner
    const container = document.querySelector('.fp-filter-cat-wrap-innner') || 
                     document.querySelector('.fp-filter-cat-wrap-inner');
    if (!container) return;
    
    // Create the items container
    const itemsContainer = document.createElement('div');
    itemsContainer.className = 'fp-filter-cat-items swiper-wrapper';
    
    // Restore the original structure with slides
    // We'll keep track of which items were previously marked as active
    const previouslyActiveItems = [...clickedItems].map(item => item.textContent.trim());
    
    // Clear the clickedItems set as we'll rebuild it
    clickedItems.clear();
    
    // Start with the expand list slide
    const expandListSlide = originalSlides.find(slide => slide.querySelector('.fp-tr-expand-list'));
    if (expandListSlide) {
        const newExpandListSlide = expandListSlide.cloneNode(true);
        
        // Make sure the text is correct
        const expandListText = newExpandListSlide.querySelector('.fp-tr-expand-list .expand-text');
        if (expandListText) {
            expandListText.textContent = 'Explore all categories';
        }
        
        // Make sure the active class is removed
        const expandListElement = newExpandListSlide.querySelector('.fp-tr-expand-list');
        if (expandListElement) {
            expandListElement.classList.remove('active');
        }
        
        itemsContainer.appendChild(newExpandListSlide);
    }
    
    // Add remaining slides - note we're NOT marking any as active since we're clearing filters
    const nonExpandListSlides = originalSlides.filter(slide => 
        !slide.querySelector('.fp-tr-expand-list')
    );
    
    // Add all non-expand slides
    nonExpandListSlides.forEach(slide => {
        itemsContainer.appendChild(slide.cloneNode(true));
    });
    
    // Clear the filter cat and add the items container
    filterCat.innerHTML = '';
    filterCat.appendChild(itemsContainer);
    
    // Create swiper container
    const swiperContainer = document.createElement('div');
    swiperContainer.className = 'swiper';
    
    // Prepare for Swiper initialization
    filterCat.innerHTML = '';
    swiperContainer.appendChild(itemsContainer);
    filterCat.appendChild(swiperContainer);
    
    // Re-initialize Swiper
    swiperInstance = new Swiper(swiperContainer, {
        slidesPerView: 'auto',
        slidesPerGroup: 1,
        spaceBetween: 8,
        freeMode: true,
        allowTouchMove: false,
        enabled: true,
        watchOverflow: true,
        preventClicksPropagation: false,
        preventClicks: false,
        slideToClickedSlide: false,
        speed: 600,
        effect: 'slide',
        simulateTouch: false,
        shortSwipes: false,
        longSwipes: false,
        followFinger: false,
        allowSlidePrev: true,
        allowSlideNext: true
    });
    
    // Get references to arrows and restore their visibility
    const nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
    const prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
    
    if (nextArrow && prevArrow) {
        nextArrow.style.display = '';
        prevArrow.style.display = 'none';
        prevArrow.classList.remove('active');
        
        // Set up slide change listener
        swiperInstance.on('slideChange', () => {
            isExpanded = swiperInstance.activeIndex !== 0;
            
            if (swiperInstance.activeIndex === 0) {
                prevArrow.style.display = 'none';
                prevArrow.classList.remove('active');
                nextArrow.style.display = '';
            } else {
                prevArrow.style.display = '';
                prevArrow.classList.add('active');
                nextArrow.style.display = 'none';
            }
        });
    }
    
    // Initialize Swiper to first position
    swiperInstance.slideTo(0, 0);
    swiperInstance.update();
    
    // Re-attach the click handler to the expand list
    const newExpandList = filterCat.querySelector('.fp-tr-expand-list');
    if (newExpandList) {
        newExpandList.addEventListener('click', handleExploreAllClick);
    }
}

// Function to update Swiper with selected items
function updateSwiper() {
    if (!swiperInstance) return;
    
    swiperInstance.params.speed = 0;
    
    // Get the Swiper wrapper
    const swiperWrapper = document.querySelector('.swiper-wrapper');
    if (!swiperWrapper) return;
    
    // Store all existing slides
    const allSlides = document.querySelectorAll('.swiper-slide');
    const slidesData = [];
    
    allSlides.forEach(slide => {
        const slideItem = slide.querySelector('.item');
        if (slideItem) {
            slidesData.push({
                slide: slide,
                item: slideItem
            });
        }
    });
    
    // Find the first slide (Explore all categories) if it exists
    const firstSlideData = slidesData.find(sd => sd.slide.querySelector('.fp-tr-expand-list'));
    
    // Sort active items alphabetically
    const sortedClicked = [...clickedItems].sort((a, b) => 
        a.textContent.trim().localeCompare(b.textContent.trim())
    );
    
    // Get all items from main category filter that aren't active and aren't in the first slide
    const mainItems = [...document.querySelectorAll('.swiper-wrapper .item')];
    const featuredUnclicked = mainItems.filter(item => 
        !clickedItems.has(item) && 
        !(firstSlideData && firstSlideData.item === item)
    );
    
    // Clear and rebuild wrapper
    swiperWrapper.innerHTML = '';
    
    // 1. First slide (if exists), 2. Active items, 3. Inactive items
    let orderedItems = [];
    
    // Add first slide first (if it exists)
    if (firstSlideData) {
        orderedItems.push(firstSlideData.item);
    }
    
    // Then add active items, followed by inactive ones
    orderedItems = [...orderedItems, ...sortedClicked, ...featuredUnclicked];
    
    orderedItems.forEach(item => {
        // Find existing slide for this item
        const existingSlideData = slidesData.find(sd => sd.item === item);
        
        if (existingSlideData) {
            // Reuse existing slide
            swiperWrapper.appendChild(existingSlideData.slide);
        } else {
            // Create new slide
            const newSlide = document.createElement('div');
            newSlide.className = 'swiper-slide';
            
            // Clone the item to avoid moving it from its original location
            const clonedItem = item.cloneNode(true);
            if (clickedItems.has(item)) {
                clonedItem.classList.add('active');
            }
            
            newSlide.appendChild(clonedItem);
            swiperWrapper.appendChild(newSlide);
        }
    });
    
    // Update Swiper
    swiperInstance.update();
    swiperInstance.slideTo(0, 0);
}

// Filter posts based on selected categories
function filterPosts() {
    const activeCategories = [...clickedItems]
        .map(item => item.dataset.categorySlug)
        .filter(slug => !!slug);
    
    console.log('Filtering posts by categories:', activeCategories);

    if (activeCategories.length === 0) {
        console.log('No categories selected, not filtering');
        return;
    }

    const postsContainer = document.querySelector('.fp-sec-home .fp-loop-posts');
    if (!postsContainer) {
        console.log('Posts container not found');
        return;
    }
    
    // First, ensure any existing loading class is removed
    postsContainer.classList.remove('loading');
    
    // Force a layout reflow to ensure the next addClass works correctly
    void postsContainer.offsetWidth;
    
    // Then add the loading class to show the overlay
    postsContainer.classList.add('loading');
    
    // Make sure the loading overlay exists and is properly positioned
    let loadingOverlay = postsContainer.querySelector('.loading-overlay');
    
    // If no loading overlay exists, create one
    if (!loadingOverlay) {
        loadingOverlay = document.createElement('div');
        loadingOverlay.className = 'loading-overlay';
        
        const spinner = document.createElement('div');
        spinner.className = 'loading-spinner';
        
        spinner.appendChild(document.createElement('div'));
        spinner.appendChild(document.createElement('div'));
        loadingOverlay.appendChild(spinner);
        
        postsContainer.appendChild(loadingOverlay);
    }
    
    // Ensure the overlay is visible
    loadingOverlay.style.display = 'flex';

    // Reset pagination state
    resetPagination();

    const data = new FormData();
    data.append('action', 'filter_posts_by_category');
    data.append('categories', JSON.stringify(activeCategories));
    // Add request for total posts count
    data.append('get_total_count', '1');

    console.log('Sending filter request with categories:', JSON.stringify(activeCategories));

    fetch(categoryFilterData.ajaxurl, {
        method: 'POST',
        body: data
    })
    .then(response => response.text())
    .then(text => {
        try {
            const json = JSON.parse(text);
            console.log('Filter response:', json);

            if (postsContainer && json.success) {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = json.data;

                const returnedContainer = tempDiv.querySelector('.fp-loop-posts');

                // Update the content
                postsContainer.innerHTML = returnedContainer
                    ? returnedContainer.innerHTML
                    : json.data;
                
                // Re-create the loading overlay since we just replaced the innerHTML
                const newLoadingOverlay = document.createElement('div');
                newLoadingOverlay.className = 'loading-overlay';
                
                const spinner = document.createElement('div');
                spinner.className = 'loading-spinner';
                
                spinner.appendChild(document.createElement('div'));
                spinner.appendChild(document.createElement('div'));
                newLoadingOverlay.appendChild(spinner);
                
                postsContainer.appendChild(newLoadingOverlay);
                
                // Remove the loading class to hide the overlay
                postsContainer.classList.remove('loading');
                
                // Check if we have a total count in the response
                if (json.total_posts !== undefined) {
                    // If total posts is less than or equal to posts per page (5),
                    // hide the Load More button
                    if (json.total_posts <= 5) {
                        noMorePosts = true;
                    } else {
                        noMorePosts = false;
                    }
                    
                    // Update button visibility
                    updateLoadMoreVisibility();
                }
            } else {
                postsContainer.classList.remove('loading');
            }

        } catch (e) {
            console.error('Error parsing JSON response:', e);
            postsContainer.classList.remove('loading');
        }
    })
    .catch((error) => {
        console.error('Error filtering posts:', error);
        if (postsContainer) {
            postsContainer.classList.remove('loading');
        }
    });
}

// Main initialization function
function initializeCategoryFilter() {
    // DOM elements
    const container = document.querySelector('.fp-filter-cat-wrap-innner');
    const filterCat = document.querySelector('.fp-filter-cat');
    const itemsContainer = document.querySelector('.fp-filter-cat-items');
    const expandList = document.querySelector('.fp-tr-expand-list');
    const items = document.querySelectorAll('.fp-filter-cat-items .item');
    const postsContainer = document.querySelector('.fp-loop-posts-wrapper .fp-loop-posts');
    
    // Prepare the container for Swiper
    const prepareContainer = () => {
        if (!itemsContainer) return null;
        
        // Add Swiper classes
        itemsContainer.classList.add('swiper-wrapper');
        
        // Wrap items in swiper-slide divs if they aren't already
        [...items].forEach(item => {
            if (!item.parentElement.classList.contains('swiper-slide')) {
                const slideDiv = document.createElement('div');
                slideDiv.className = 'swiper-slide';
                item.parentNode.insertBefore(slideDiv, item);
                slideDiv.appendChild(item);
            }
        });
        
        // Create container for the Swiper instance
        const swiperContainer = document.createElement('div');
        swiperContainer.className = 'swiper';
        
        // Move itemsContainer inside swiperContainer
        itemsContainer.parentNode.insertBefore(swiperContainer, itemsContainer);
        swiperContainer.appendChild(itemsContainer);
        
        return swiperContainer;
    };
    
    // Initialize Swiper slider
    const initializeSwiper = () => {
        if (swiperInstance) {
            swiperInstance.destroy(true, true);
            swiperInstance = null;
        }
        
        try {
            // Prepare the container structure
            const swiperContainer = prepareContainer();
            if (!swiperContainer) return;
            
            // Initialize Swiper
            swiperInstance = new Swiper(swiperContainer, {
                slidesPerView: 'auto',
                slidesPerGroup: 1,
                spaceBetween: 8,
                freeMode: true, // Enable free mode for better handling of variable width slides
                allowTouchMove: false, // Disable touch/mouse dragging
                enabled: true,
                watchOverflow: true,
                preventClicksPropagation: false,
                preventClicks: false,
                slideToClickedSlide: false,
                speed: 600, // Slide transition duration
                effect: 'slide',
                // Only allow programmatic sliding
                simulateTouch: false,
                shortSwipes: false,
                longSwipes: false,
                followFinger: false,
                allowSlidePrev: true,
                allowSlideNext: true
            });
            
            // Add slide change listener to handle arrow visibility
            const nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
            const prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
            
            if (nextArrow && prevArrow) {
                // Initially hide prev arrow and show next arrow
                prevArrow.style.display = 'none';
                prevArrow.classList.remove('active');
                nextArrow.style.display = '';
                
                swiperInstance.on('slideChange', () => {
                    isExpanded = swiperInstance.activeIndex !== 0;
                    
                    if (swiperInstance.activeIndex === 0) {
                        // When at the beginning, hide prev arrow and show next arrow
                        prevArrow.style.display = 'none';
                        prevArrow.classList.remove('active');
                        nextArrow.style.display = '';
                    } else {
                        // When scrolled, show prev arrow with active class and hide next arrow
                        prevArrow.style.display = '';
                        prevArrow.classList.add('active');
                        nextArrow.style.display = 'none';
                    }
                });
            }
            
            // Force a layout update after initialization
            setTimeout(() => {
                if (swiperInstance) {
                    swiperInstance.update();
                }
            }, 50);
            
            return swiperInstance;
        } catch (error) {
            console.error('Error initializing Swiper:', error);
            return null;
        }
    };
    
    // Get references to the arrow elements (created by PHP)
    let nextArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-next');
    let prevArrow = document.querySelector('.fp-arrow-wrap.fp-arrow-prev');
    
    // Set initial arrow visibility
    if (nextArrow && prevArrow) {
        prevArrow.style.display = 'none'; // Initially hide prev arrow
    }
    
    // Set up loading overlay for posts container
    if (postsContainer) {
        const loadingOverlay = document.createElement('div');
        loadingOverlay.className = 'loading-overlay';
        
        const spinner = document.createElement('div');
        spinner.className = 'loading-spinner';
        
        const div1 = document.createElement('div');
        const div2 = document.createElement('div');
        
        spinner.appendChild(div1);
        spinner.appendChild(div2);
        loadingOverlay.appendChild(spinner);
        
        postsContainer.appendChild(loadingOverlay);
    }
    
    // Attach event listeners
    nextArrow?.addEventListener('click', handleNextArrowClick);
    prevArrow?.addEventListener('click', handlePrevArrowClick);
    expandList?.addEventListener('click', handleExploreAllClick);
    
    // Add span for toggle text if it doesn't exist
    expandList?.querySelector('.expand-text') || (() => {
        const textSpan = document.createElement('span');
        textSpan.className = 'expand-text';
        textSpan.textContent = 'All categories';
        expandList?.appendChild(textSpan);
    })();
    
    // Item click handling for filtering
    document.addEventListener('click', e => {
        // Find closest .item parent if clicked on a child
        const item = e.target.closest('.item');
        if (!item) return;
        
        // Check if it's a category item - either direct, in Swiper, or in all-categories
        const isInSwiperSlide = !!item.closest('.swiper-slide');
        const isInFilterCat = !!item.closest('.fp-filter-cat-items');
        const isInAllCategories = !!item.closest('.fp-all-categories-items');
        const isCategoryItem = isInSwiperSlide || isInFilterCat || isInAllCategories;
        
        if (!isCategoryItem) return;
        
        // Skip handling clicks in fp-all-categories-items as they have their own handlers
        if (isInAllCategories) return;
        
        // Skip handling clicks related to the "Explore all categories" element
        if (item.closest('.fp-tr-expand-list')) return;
        
        // Check if this item is in the first slide with the expand list
        const slideParent = item.closest('.swiper-slide');
        if (slideParent) {
            // Find all slides and check if this is the first one
            const slides = document.querySelectorAll('.swiper-wrapper > .swiper-slide');
            const isFirstSlide = slides.length > 0 && slides[0] === slideParent;
            
            // If this is the first slide and contains the expand list, skip filtering
            if (isFirstSlide && slideParent.querySelector('.fp-tr-expand-list')) {
                return;
            }
        }
        
        // Toggle item active state
        if (item.classList.contains('active')) {
            item.classList.remove('active');
            clickedItems.delete(item);
            
            // If this was an item from all-categories that was moved to main filter
            // We need to make the original item visible again
            const categoryName = item.textContent.trim();
            const allCategoriesItems = document.querySelectorAll('.fp-all-categories-items .item');
            const hiddenItem = Array.from(allCategoriesItems)
                .find(hiddenItem => hiddenItem.textContent.trim() === categoryName && hiddenItem.style.display === 'none');
            
            if (hiddenItem) {
                hiddenItem.style.display = '';
            }
        } else {
            if (clickedItems.size < 4) {
                item.classList.add('active');
                clickedItems.add(item);
            } else {
                // CHANGED: Replace alert with notification
                showNotification('You can only select up to 4 categories', 'warning');
                return; // Max items reached
            }
        }
        
        // Temporarily disable transitions
        if (swiperInstance) {
            swiperInstance.params.speed = 0;
            
            // Properly detach slides to preserve Swiper structure
            const swiperWrapper = document.querySelector('.swiper-wrapper');
            const allSlides = document.querySelectorAll('.swiper-slide');
            const detachedSlides = [];
            
            // Store slide references and their items
            allSlides.forEach(slide => {
                const slideItem = slide.querySelector('.item');
                if (slideItem) {
                    detachedSlides.push({
                        slide: slide,
                        item: slideItem
                    });
                }
                // Don't remove slides from DOM yet
            });
            
            // Find the first slide (Explore all categories) if it exists
            const firstSlideData = detachedSlides.find(sd => sd.slide.querySelector('.fp-tr-expand-list'));
            
            // Sort items based on active status and alphabetically
            const sortedClicked = [...clickedItems].sort((a, b) => 
                a.textContent.trim().localeCompare(b.textContent.trim())
            );
            
            // Get unclicked items from detached slides that aren't in the first slide
            const unclickedItems = detachedSlides
                .map(slideData => slideData.item)
                .filter(slideItem => 
                    !clickedItems.has(slideItem) && 
                    !(firstSlideData && firstSlideData.item === slideItem)
                );
            
            // Clear the wrapper but keep it in DOM
            if (swiperWrapper) {
                swiperWrapper.innerHTML = '';
                
                // Build ordered items list: 1. First slide 2. Active items 3. Inactive items
                let orderedItems = [];
                
                // Add first slide first (if it exists)
                if (firstSlideData) {
                    orderedItems.push(firstSlideData.item);
                }
                
                // Then add active items, followed by inactive ones
                orderedItems = [...orderedItems, ...sortedClicked, ...unclickedItems];
                
                // For each item, either find its original slide or create a new one
                orderedItems.forEach(itemToPlace => {
                    const existingSlideData = detachedSlides.find(sd => sd.item === itemToPlace);
                    
                    if (existingSlideData) {
                        // Reuse existing slide
                        swiperWrapper.appendChild(existingSlideData.slide);
                    } else {
                        // Create new slide if needed
                        const newSlide = document.createElement('div');
                        newSlide.className = 'swiper-slide';
                        newSlide.appendChild(itemToPlace);
                        swiperWrapper.appendChild(newSlide);
                    }
                });
                
                // Update Swiper
                swiperInstance.update();
                
                // Reset Swiper position
                swiperInstance.slideTo(0, 0);
                
                // Re-enable transitions
                setTimeout(() => {
                    swiperInstance.params.speed = 600;
                    
                    // Make sure arrows have correct visibility
                    if (nextArrow && prevArrow) {
                        if (swiperInstance.activeIndex === 0) {
                            nextArrow.style.display = '';
                            prevArrow.style.display = 'none';
                            prevArrow.classList.remove('active');
                        } else {
                            nextArrow.style.display = 'none';
                            prevArrow.style.display = '';
                            prevArrow.classList.add('active');
                        }
                    }
                    
                    // Force another update
                    swiperInstance.update();
                }, 50);
            }
        }
        
        // Trigger post filtering
        filterPosts();
    });
    
    // Initialize Swiper on page load
    initializeSwiper();
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', initializeCategoryFilter);



// Add to filter-posts.js (append to the end)

// Global variables for pagination
let currentPage = 1;
let isLoading = false;
let noMorePosts = false;

// Function to initialize the Load More button
function initializeLoadMore() {
    // Create Load More button if it doesn't exist
    if (!document.querySelector('.fp-load-more-wrap')) {
        const postsContainer = document.querySelector('.fp-loop-posts-wrapper .fp-loop-posts');
        if (!postsContainer) return;
        
        const loadMoreWrap = document.createElement('div');
        loadMoreWrap.className = 'fp-load-more-wrap';
        
        const loadMoreButton = document.createElement('a');
        loadMoreButton.href = '#';
        loadMoreButton.className = 'fp-btn fp-btn-outline-1';
        loadMoreButton.textContent = 'Load More';
        
        loadMoreWrap.appendChild(loadMoreButton);
        
        // Insert after posts container
        postsContainer.parentNode.insertBefore(loadMoreWrap, postsContainer.nextSibling);
        
        // Add click handler to the button
        loadMoreButton.addEventListener('click', handleLoadMore);
        
        // Initially check if we need to show the button
        updateLoadMoreVisibility();
    }
}

// Function to update Load More button visibility
function updateLoadMoreVisibility() {
    const loadMoreWrap = document.querySelector('.fp-load-more-wrap');
    if (!loadMoreWrap) return;
    
    // Hide Load More if no more posts or if loading
    if (noMorePosts) {
        loadMoreWrap.style.display = 'none';
    } else if (isLoading) {
        // Keep it visible but in loading state
        loadMoreWrap.style.display = '';
    } else {
        loadMoreWrap.style.display = '';
    }
}

// Enhanced handleLoadMore function with proper loading overlay handling
function handleLoadMore(e) {
    e.preventDefault();
    
    if (isLoading || noMorePosts) return;
    
    // Mark as loading
    isLoading = true;
    
    // Update button state
    const loadMoreButton = document.querySelector('.fp-load-more-wrap .fp-btn');
    if (loadMoreButton) {
        loadMoreButton.classList.add('loading');
        loadMoreButton.textContent = 'Loading...';
    }
    
    // Get active categories
    const activeCategories = [...clickedItems]
        .map(item => item.dataset.categorySlug)
        .filter(slug => !!slug);
    
    // Get posts container and prepare loading overlay
    const postsContainer = document.querySelector('.fp-loop-posts-wrapper .fp-loop-posts');
    if (postsContainer) {
        // Show loading indicator on posts container
        postsContainer.classList.add('loading');
        
        // Ensure loading overlay exists
        let loadingOverlay = postsContainer.querySelector('.loading-overlay');
        if (!loadingOverlay) {
            loadingOverlay = document.createElement('div');
            loadingOverlay.className = 'loading-overlay';
            
            const spinner = document.createElement('div');
            spinner.className = 'loading-spinner';
            
            spinner.appendChild(document.createElement('div'));
            spinner.appendChild(document.createElement('div'));
            loadingOverlay.appendChild(spinner);
            
            postsContainer.appendChild(loadingOverlay);
        }
        
        // Ensure the overlay is visible
        loadingOverlay.style.display = 'flex';
    }
    
    // Increment page number
    currentPage++;
    
    // Build request data
    const data = new FormData();
    data.append('action', 'load_more_posts');
    data.append('page', currentPage);
    data.append('categories', JSON.stringify(activeCategories));
    
    // Add request for total posts to check if there will be more after this batch
    data.append('get_total_count', '1');
    
    // Fetch more posts
    fetch(categoryFilterData.ajaxurl, {
        method: 'POST',
        body: data
    })
    .then(response => response.text())
    .then(text => {
        try {
            const json = JSON.parse(text);
            
            if (postsContainer && json.success) {
                // Remove loading state from container
                postsContainer.classList.remove('loading');
                
                // Create a temporary div to parse the returned HTML
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = json.data;
                
                // Check if the returned data has posts
                const returnedItems = tempDiv.querySelectorAll('article.item');
                
                if (returnedItems.length === 0 || json.data.trim() === '' || json.data.includes('fp-no-posts')) {
                    // No more posts
                    noMorePosts = true;
                } else {
                    // Append new posts to the container
                    returnedItems.forEach(item => {
                        postsContainer.appendChild(item);
                    });
                    
                    // Check if there are more posts after this batch
                    if (json.total_posts !== undefined) {
                        // Calculate how many posts are loaded so far
                        const totalLoadedPosts = 5 * currentPage; // 5 posts per page
                        
                        // If loaded posts count is >= total posts, there are no more to load
                        if (totalLoadedPosts >= json.total_posts) {
                            noMorePosts = true;
                        }
                    } else {
                        // If no total_posts info, check if fewer than expected posts were returned
                        if (returnedItems.length < 5) {
                            noMorePosts = true;
                        }
                    }
                }
            } else {
                // Error or no more posts
                noMorePosts = true;
                
                // Remove loading state
                if (postsContainer) {
                    postsContainer.classList.remove('loading');
                }
            }
        } catch (e) {
            console.error('Error parsing JSON response:', e);
            noMorePosts = true;
            
            // Remove loading state
            if (postsContainer) {
                postsContainer.classList.remove('loading');
            }
        }
        
        // Reset loading state
        isLoading = false;
        
        // Update button state
        if (loadMoreButton) {
            loadMoreButton.classList.remove('loading');
            loadMoreButton.textContent = 'Load More';
        }
        
        // Update button visibility
        updateLoadMoreVisibility();
    })
    .catch(error => {
        console.error('Error loading more posts:', error);
        isLoading = false;
        
        // Remove loading state
        if (postsContainer) {
            postsContainer.classList.remove('loading');
        }
        
        // Reset button state
        if (loadMoreButton) {
            loadMoreButton.classList.remove('loading');
            loadMoreButton.textContent = 'Load More';
        }
        
        // Show a notification
        showNotification('Failed to load more posts. Please try again.', 'error');
        
        // Update button visibility
        updateLoadMoreVisibility();
    });
}

// Reset pagination when filtering posts
function resetPagination() {
    currentPage = 1;
    noMorePosts = false;
    
    // Don't immediately update visibility as we need to wait
    // for the filter response to determine if there are more posts
}

// Modify the filterPosts function to reset pagination
const originalFilterPosts = filterPosts;
filterPosts = function() {
    // Reset pagination before filtering
    resetPagination();
    
    // Call original function
    originalFilterPosts();
};

// Initialize Load More button when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    initializeLoadMore();
    
    // Also initialize when the posts are loaded/filtered
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                // Check if posts container was modified
                if (mutation.target.classList.contains('fp-loop-posts')) {
                    updateLoadMoreVisibility();
                }
            }
        });
    });
    
    const postsContainer = document.querySelector('.fp-loop-posts-wrapper .fp-loop-posts');
    if (postsContainer) {
        observer.observe(postsContainer, { childList: true });
    }
});
<?php
/**
 * Template Name: Courses Page
 * 
 * Class Finder page with filters and course grid
 *
 * @package NourishLearnEngage
 */

get_header();
?>

<div class="min-h-screen bg-background" style="padding-top: 90px;">
    <!-- Dark Header Banner -->
    <section class="py-12 md:py-16" style="background-color: rgb(42, 37, 34);">
        <div class="container mx-auto px-4 md:px-8 lg:px-16 text-center">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-serif font-medium text-white uppercase tracking-wider mb-4" style="font-family: 'Playfair Display', serif;">
                All Courses
            </h1>
            <p class="text-white/70 text-sm md:text-base uppercase tracking-wide" style="font-family: 'Inter', sans-serif;">
                Find the perfect workout or wellness class to match your mood.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-8 md:py-12 bg-background">
        <div class="container mx-auto px-4 md:px-8 lg:px-16">
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- Filters Sidebar -->
                <aside class="flex-shrink-0" style="width: 230px;">
                    <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-sm sticky top-24">
                        <div class="flex items-center justify-between mb-6 pb-4 border-b border-gray-100">
                            <span class="text-base font-semibold" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                Filters (<span id="filter-count" class="text-primary">0</span>)
                            </span>
                            <button id="clear-filters" class="text-sm font-medium text-primary hover:text-primary/80 transition-colors disabled:opacity-40 disabled:cursor-not-allowed" style="font-family: 'Inter', sans-serif;" disabled>
                                Clear All
                            </button>
                        </div>
                        
                        <div class="space-y-2">
                            <?php
                            $filterCategories = [
                                'YOGA', 'FITNESS', 'MINDFULNESS', 'WELLNESS', 'SKILLS',
                                'DURATION', 'FOCUS AREA', 'EQUIPMENT', 'DIFFICULTY', 'INTENSITY', 'INSTRUCTORS'
                            ];
                            
                            foreach ($filterCategories as $index => $filter) : ?>
                                <div class="filter-group">
                                    <button class="filter-category w-full flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all duration-200 hover:bg-gray-50 hover:shadow-sm border border-transparent hover:border-gray-200" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);" data-filter-index="<?php echo $index; ?>">
                                        <span class="font-semibold"><?php echo esc_html($filter); ?></span>
                                        <svg class="w-5 h-5 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </aside>

                <!-- Courses Grid -->
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-6">
                        <span class="text-sm font-medium" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <span id="course-count">12</span> Classes
                        </span>
                        <select id="sort-by" class="px-4 py-2 rounded-lg border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-primary" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            <option value="newest">Newest</option>
                            <option value="oldest">Oldest</option>
                            <option value="duration">Duration</option>
                            <option value="popular">Popular</option>
                        </select>
                    </div>

                    <!-- Courses Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="courses-grid">
                        <?php
                        // Dummy courses data matching the image
                        $courses = [
                            [
                                'title' => 'Morning Elixir',
                                'instructor' => 'Diana Wiler',
                                'category' => 'NUTRITION',
                                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
                                'duration' => '5:14',
                                'difficulty' => 'Beginner',
                                'series' => '3 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Glow & Radiate',
                                'instructor' => 'Diana Wiler',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
                                'duration' => '7:18',
                                'difficulty' => 'Beginner',
                                'series' => '3 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Breath of Presence',
                                'instructor' => 'Diana Wiler',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
                                'duration' => '10:05',
                                'difficulty' => 'Beginner',
                                'series' => '3 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Fire Within',
                                'instructor' => 'Diana Wiler',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
                                'duration' => '8:16',
                                'difficulty' => 'Beginner',
                                'series' => '3 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Circulation & Renewal',
                                'instructor' => 'Diana Wiler',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
                                'duration' => '2:03',
                                'difficulty' => 'Beginner',
                                'series' => '3 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Essence of Hydration',
                                'instructor' => 'Diana Wiler',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
                                'duration' => '3:37',
                                'difficulty' => 'Beginner',
                                'series' => '3 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'The Art of Renewal',
                                'instructor' => 'Diana Wiler',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
                                'duration' => '3:25',
                                'difficulty' => 'Beginner',
                                'series' => '7 Day Reset Ritual',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Stress Relief Protocol',
                                'instructor' => 'Emily Stone',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
                                'duration' => '6:21',
                                'difficulty' => 'Beginner',
                                'series' => 'Embodied Recovery',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Acupressure Wind Down',
                                'instructor' => 'Emily Stone',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=600',
                                'duration' => '5:17',
                                'difficulty' => 'Beginner',
                                'series' => 'Embodied Recovery',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Energy & Immunity Tea',
                                'instructor' => 'Emily Stone',
                                'category' => 'NUTRITION',
                                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
                                'duration' => '2:09',
                                'difficulty' => 'Beginner',
                                'series' => 'Embodied Recovery',
                                'premium' => true,
                            ],
                            [
                                'title' => 'Gua Sha Tension Release',
                                'instructor' => 'Emily Stone',
                                'category' => 'SELF-CARE',
                                'image' => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?w=600',
                                'duration' => '7:45',
                                'difficulty' => 'Beginner',
                                'series' => 'Embodied Recovery',
                                'premium' => true,
                            ],
                            [
                                'title' => 'How To Nourish Your Microbiome',
                                'instructor' => 'Dr. Amy Shah',
                                'category' => 'NUTRITION',
                                'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600',
                                'duration' => '3:18',
                                'difficulty' => 'Beginner',
                                'series' => '7 Days to Gut Health',
                                'premium' => true,
                            ],
                        ];

                        foreach ($courses as $course) : 
                            $course_slug = sanitize_title($course['title']);
                        ?>
                            <a href="<?php echo esc_url(home_url('/course/' . $course_slug . '/')); ?>" class="group course-card bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-lg transition-all duration-300" 
                               data-title="<?php echo esc_attr($course['title']); ?>"
                               data-category="<?php echo esc_attr($course['category']); ?>"
                               data-instructor="<?php echo esc_attr($course['instructor']); ?>"
                               data-difficulty="<?php echo esc_attr($course['difficulty']); ?>"
                               data-duration="<?php echo esc_attr($course['duration']); ?>"
                               data-series="<?php echo esc_attr($course['series'] ?? ''); ?>">
                                <div class="relative">
                                    <img 
                                        src="<?php echo esc_url($course['image']); ?>" 
                                        alt="<?php echo esc_attr($course['title']); ?>"
                                        class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300"
                                    >
                                    <!-- Premium Badge -->
                                    <?php if ($course['premium']) : ?>
                                        <div class="absolute top-2 right-2 px-2 py-1 rounded bg-white/90 text-xs font-semibold flex items-center gap-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                            Premium
                                        </div>
                                    <?php endif; ?>
                                    <!-- Duration Overlay -->
                                    <div class="absolute top-2 left-2 px-2 py-1 rounded bg-black/70 text-white text-xs font-medium" style="font-family: 'Inter', sans-serif;">
                                        <?php echo esc_html($course['duration']); ?>
                                    </div>
                                </div>
                                
                                <div class="p-4">
                                    <h3 class="font-semibold text-base mb-1" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                                        <?php echo esc_html($course['title']); ?>
                                    </h3>
                                    <p class="text-sm mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                        <?php echo esc_html($course['instructor']); ?>
                                    </p>
                                    <p class="text-sm mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                        <?php echo esc_html($course['difficulty']); ?>
                                    </p>
                                    <?php if ($course['series']) : ?>
                                        <p class="text-sm mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">
                                            Series: <span class="underline"><?php echo esc_html($course['series']); ?></span>
                                        </p>
                                    <?php endif; ?>
                                    <span class="inline-block px-2 py-1 rounded text-xs font-medium uppercase" style="font-family: 'Inter', sans-serif; background-color: #ECE7E8; color: rgb(74, 56, 54);">
                                        <?php echo esc_html($course['category']); ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Load More Button -->
                    <div class="text-center mt-12">
                        <button class="text-sm font-medium uppercase tracking-wide underline hover:no-underline transition-colors" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">
                            See More Classes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.filter-category.active {
    background-color: #909A78;
    color: white;
}

.filter-category.active svg {
    transform: rotate(180deg);
}

.course-card.hidden {
    display: none;
}

.filter-group {
    position: relative;
}

.filter-dropdown {
    display: none;
    margin-top: 0.75rem;
    padding: 0.75rem;
    background-color: #f9fafb;
    border-radius: 0.75rem;
    border: 1px solid #e5e7eb;
    max-height: 320px;
    overflow-y: auto;
    width: 100%;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}

.filter-group .filter-dropdown.show {
    display: block;
    animation: slideDown 0.2s ease;
}

.filter-option-item {
    user-select: none;
    margin-bottom: 0.5rem;
    padding: 0.625rem 0.75rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
}

.filter-option-item:last-child {
    margin-bottom: 0;
}

.filter-option-item:hover {
    background-color: #f0f4f0;
    transform: translateX(2px);
}

.filter-checkbox {
    width: 20px;
    height: 20px;
    cursor: pointer;
    accent-color: #909A78;
    flex-shrink: 0;
    transition: all 0.2s ease;
}

.filter-checkbox:hover {
    transform: scale(1.1);
}

.filter-checkbox:checked + span {
    font-weight: 600;
    color: #909A78;
}

.filter-option-item:has(.filter-checkbox:checked) {
    background-color: #f0f4f0;
    border-left: 3px solid #909A78;
    padding-left: calc(0.75rem - 3px);
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Course data (from PHP)
    const coursesData = <?php echo json_encode($courses); ?>;
    let filteredCourses = [...coursesData];
    let activeFilters = {};
    let currentSort = 'newest';

    // Filter toggle functionality
    const filterCategories = document.querySelectorAll('.filter-category');
    const clearFiltersBtn = document.getElementById('clear-filters');
    const filterCount = document.getElementById('filter-count');
    const coursesGrid = document.getElementById('courses-grid');
    const courseCount = document.getElementById('course-count');

    // Initialize filter dropdowns
    filterCategories.forEach((btn, index) => {
        const filterName = btn.querySelector('span').textContent.trim();
        const filterGroup = btn.closest('.filter-group') || btn.parentElement;
        const dropdown = document.createElement('div');
        dropdown.className = 'filter-dropdown';
        dropdown.id = `dropdown-${index}`;
        
        // Add filter options based on filter type
        let options = [];
        if (filterName === 'YOGA' || filterName === 'FITNESS' || filterName === 'MINDFULNESS' || filterName === 'WELLNESS' || filterName === 'SKILLS') {
            // For category filters, show actual categories from courses
            const categories = [...new Set(coursesData.map(c => c.category))];
            options = ['All', ...categories];
        } else if (filterName === 'DURATION') {
            options = ['All', 'Under 5 min', '5-10 min', '10-20 min', '20+ min'];
        } else if (filterName === 'DIFFICULTY') {
            options = ['All', 'Beginner', 'Intermediate', 'Advanced'];
        } else if (filterName === 'INTENSITY') {
            options = ['All', 'Low', 'Medium', 'High'];
        } else if (filterName === 'INSTRUCTORS') {
            const instructors = [...new Set(coursesData.map(c => c.instructor))];
            options = ['All', ...instructors];
        } else if (filterName === 'FOCUS AREA') {
            options = ['All', 'Core', 'Flexibility', 'Strength', 'Balance', 'Cardio'];
        } else if (filterName === 'EQUIPMENT') {
            options = ['All', 'No Equipment', 'Mat', 'Weights', 'Resistance Bands'];
        } else {
            options = ['All', 'Option 1', 'Option 2', 'Option 3'];
        }

        options.forEach(option => {
            const optionItem = document.createElement('label');
            optionItem.className = 'filter-option-item flex items-center gap-3 cursor-pointer';
            optionItem.style.fontFamily = "'Inter', sans-serif";
            optionItem.style.color = 'rgb(74, 56, 54)';
            
            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'filter-checkbox';
            checkbox.value = option;
            checkbox.dataset.filterName = filterName;
            checkbox.dataset.filterValue = option;
            
            const checkboxLabel = document.createElement('span');
            checkboxLabel.textContent = option;
            checkboxLabel.className = 'flex-1 text-sm';
            checkboxLabel.style.fontFamily = "'Inter', sans-serif";
            
            optionItem.appendChild(checkbox);
            optionItem.appendChild(checkboxLabel);
            
            checkbox.addEventListener('change', function(e) {
                e.stopPropagation();
                
                if (option === 'All') {
                    // If "All" is checked, uncheck all others and clear filter
                    if (this.checked) {
                        dropdown.querySelectorAll('.filter-checkbox').forEach(cb => {
                            if (cb !== this) cb.checked = false;
                        });
                        delete activeFilters[filterName];
                        btn.classList.remove('active');
                    }
                } else {
                    // Uncheck "All" if any other option is selected
                    const allCheckbox = dropdown.querySelector('.filter-checkbox[value="All"]');
                    if (allCheckbox) allCheckbox.checked = false;
                    
                    // Get all checked values for this filter
                    const checkedValues = Array.from(dropdown.querySelectorAll('.filter-checkbox:checked'))
                        .map(cb => cb.value)
                        .filter(v => v !== 'All');
                    
                    if (checkedValues.length > 0) {
                        activeFilters[filterName] = checkedValues;
                        btn.classList.add('active');
                    } else {
                        delete activeFilters[filterName];
                        btn.classList.remove('active');
                    }
                }
                
                updateFilters();
                renderCourses();
            });
            
            dropdown.appendChild(optionItem);
        });

        filterGroup.appendChild(dropdown);

        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            
            const isActive = this.classList.contains('active');
            
            // Close all other dropdowns
            document.querySelectorAll('.filter-category').forEach(b => {
                if (b !== this) {
                    b.classList.remove('active');
                    const otherFilterGroup = b.closest('.filter-group');
                    if (otherFilterGroup) {
                        const otherDropdown = otherFilterGroup.querySelector('.filter-dropdown');
                        if (otherDropdown) otherDropdown.classList.remove('show');
                    }
                }
            });

            // Toggle this dropdown
            this.classList.toggle('active');
            const dropdownEl = filterGroup.querySelector(`#dropdown-${index}`);
            if (dropdownEl) {
                if (isActive) {
                    dropdownEl.classList.remove('show');
                } else {
                    dropdownEl.classList.add('show');
                }
            }
        });
    });

    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.filter-group') && !e.target.closest('.filter-dropdown')) {
            document.querySelectorAll('.filter-category').forEach(btn => {
                btn.classList.remove('active');
            });
            document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });

    clearFiltersBtn.addEventListener('click', function() {
        filterCategories.forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
            dropdown.classList.remove('show');
            // Uncheck all checkboxes
            dropdown.querySelectorAll('.filter-checkbox').forEach(checkbox => {
                checkbox.checked = false;
            });
        });
        activeFilters = {};
        updateFilters();
        renderCourses();
    });

    function updateFilters() {
        // Count total active filter categories (not individual selections)
        const count = Object.keys(activeFilters).length;
        filterCount.textContent = count;
        
        // Enable/disable clear button
        const clearBtn = document.getElementById('clear-filters');
        if (clearBtn) {
            if (count > 0) {
                clearBtn.disabled = false;
                clearBtn.classList.remove('opacity-40', 'cursor-not-allowed');
                clearBtn.classList.add('opacity-100');
            } else {
                clearBtn.disabled = true;
                clearBtn.classList.add('opacity-40', 'cursor-not-allowed');
                clearBtn.classList.remove('opacity-100');
            }
        }
    }

    // Filter courses
    function filterCourses() {
        filteredCourses = coursesData.filter(course => {
            // Category filters - check if any category filter is active
            const categoryFilters = ['YOGA', 'FITNESS', 'MINDFULNESS', 'WELLNESS', 'SKILLS'];
            let hasCategoryFilter = false;
            let categoryMatch = true;
            
            categoryFilters.forEach(filterKey => {
                if (activeFilters[filterKey]) {
                    hasCategoryFilter = true;
                    const filterValues = Array.isArray(activeFilters[filterKey]) ? activeFilters[filterKey] : [activeFilters[filterKey]];
                    // Check if course category matches any selected filter value
                    if (!filterValues.includes(course.category)) {
                        categoryMatch = false;
                    }
                }
            });
            
            if (hasCategoryFilter && !categoryMatch) return false;

            // Difficulty filter (can be array for multiple selections)
            if (activeFilters['DIFFICULTY']) {
                const difficultyValues = Array.isArray(activeFilters['DIFFICULTY']) ? activeFilters['DIFFICULTY'] : [activeFilters['DIFFICULTY']];
                if (!difficultyValues.includes(course.difficulty)) {
                    return false;
                }
            }

            // Instructor filter (can be array for multiple selections)
            if (activeFilters['INSTRUCTORS']) {
                const instructorValues = Array.isArray(activeFilters['INSTRUCTORS']) ? activeFilters['INSTRUCTORS'] : [activeFilters['INSTRUCTORS']];
                if (!instructorValues.includes(course.instructor)) {
                    return false;
                }
            }

            // Duration filter (can be array for multiple selections)
            if (activeFilters['DURATION']) {
                const durationValues = Array.isArray(activeFilters['DURATION']) ? activeFilters['DURATION'] : [activeFilters['DURATION']];
                const durationMinutes = parseInt(course.duration.split(':')[0]);
                const durationSeconds = parseInt(course.duration.split(':')[1]);
                const totalSeconds = durationMinutes * 60 + durationSeconds;
                
                let durationMatch = false;
                durationValues.forEach(durationFilter => {
                    if (durationFilter === 'Under 5 min' && totalSeconds < 300) durationMatch = true;
                    if (durationFilter === '5-10 min' && totalSeconds >= 300 && totalSeconds < 600) durationMatch = true;
                    if (durationFilter === '10-20 min' && totalSeconds >= 600 && totalSeconds < 1200) durationMatch = true;
                    if (durationFilter === '20+ min' && totalSeconds >= 1200) durationMatch = true;
                });
                
                if (!durationMatch) return false;
            }

            return true;
        });
    }

    // Sort courses
    function sortCourses() {
        filteredCourses.sort((a, b) => {
            if (currentSort === 'newest') {
                // Default order (as in array) - keep original order
                const aIndex = coursesData.findIndex(c => c.title === a.title);
                const bIndex = coursesData.findIndex(c => c.title === b.title);
                return aIndex - bIndex;
            } else if (currentSort === 'oldest') {
                // Reverse order
                const aIndex = coursesData.findIndex(c => c.title === a.title);
                const bIndex = coursesData.findIndex(c => c.title === b.title);
                return bIndex - aIndex;
            } else if (currentSort === 'duration') {
                const aDuration = parseInt(a.duration.split(':')[0]) * 60 + parseInt(a.duration.split(':')[1]);
                const bDuration = parseInt(b.duration.split(':')[0]) * 60 + parseInt(b.duration.split(':')[1]);
                return aDuration - bDuration;
            } else if (currentSort === 'popular') {
                // Sort by title alphabetically
                return a.title.localeCompare(b.title);
            }
            return 0;
        });
    }

    // Render courses
    function renderCourses() {
        filterCourses();
        sortCourses();

        courseCount.textContent = filteredCourses.length;

        // Get all course cards
        const courseCards = Array.from(coursesGrid.querySelectorAll('.course-card'));
        
        // Hide all cards first
        courseCards.forEach(card => {
            card.classList.add('hidden');
        });

        // Show filtered courses in sorted order
        filteredCourses.forEach((filteredCourse) => {
            const card = courseCards.find(card => {
                const title = card.getAttribute('data-title');
                return title === filteredCourse.title;
            });
            
            if (card) {
                card.classList.remove('hidden');
            }
        });

        // Reorder cards in DOM to match sorted order
        if (currentSort !== 'newest') {
            filteredCourses.forEach((filteredCourse) => {
                const card = courseCards.find(card => {
                    const title = card.getAttribute('data-title');
                    return title === filteredCourse.title;
                });
                if (card && card.parentElement) {
                    coursesGrid.appendChild(card);
                }
            });
        } else {
            // Restore original order for newest
            coursesData.forEach((course) => {
                const card = courseCards.find(card => {
                    const title = card.getAttribute('data-title');
                    return title === course.title;
                });
                if (card && card.parentElement) {
                    coursesGrid.appendChild(card);
                }
            });
        }

        // Show empty state if no courses
        if (filteredCourses.length === 0) {
            showEmptyState();
        } else {
            hideEmptyState();
        }
    }

    function showEmptyState() {
        let emptyState = document.getElementById('empty-state');
        if (!emptyState) {
            emptyState = document.createElement('div');
            emptyState.id = 'empty-state';
            emptyState.className = 'col-span-full text-center py-12';
            emptyState.innerHTML = `
                <svg class="w-16 h-16 mx-auto mb-4 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: rgb(74, 56, 54);">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-lg font-semibold mb-2" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54);">No courses found</p>
                <p class="text-sm" style="font-family: 'Inter', sans-serif; color: rgb(74, 56, 54); opacity: 0.7;">Try adjusting your filters</p>
            `;
            coursesGrid.appendChild(emptyState);
        }
    }

    function hideEmptyState() {
        const emptyState = document.getElementById('empty-state');
        if (emptyState) {
            emptyState.remove();
        }
    }

    // Sort functionality
    const sortBy = document.getElementById('sort-by');
    sortBy.addEventListener('change', function() {
        currentSort = this.value;
        renderCourses();
    });

    // Load More functionality
    const seeMoreBtn = document.querySelector('button:contains("See More Classes")');
    const seeMoreButton = document.querySelector('button');
    if (seeMoreButton && seeMoreButton.textContent.includes('See More')) {
        seeMoreButton.addEventListener('click', function() {
            // Load more courses (in a real app, this would fetch from server)
            alert('Loading more classes...');
        });
    }

    // Initial render
    renderCourses();
});
</script>

<?php
get_footer();
?>

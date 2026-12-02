@php
    $occupations = [
        "Accountants and Auditors", "Actors", "Actuaries", "Administrative Services Managers",
        "Advertising and Promotions Managers", "Advertising Sales Agents",
        "Aerospace Engineers", "Agricultural Engineers", "Air Traffic Controllers",
        "Aircraft Mechanics and Service Technicians", "Ambulance Drivers and Attendants",
        "Anesthesiologists", "Animal Control Workers", "Animators",
        "Arbitrators, Mediators, and Conciliators", "Architects, Except Landscape and Naval",
        "Architectural and Engineering Managers", "Archivists", "Art Directors",
        "Athletic Trainers", "Atmospheric and Space Scientists", "Audiologists",
        "Automotive Body and Related Repairers",
        "Automotive Service Technicians and Mechanics", "Baggage Porters and Bellhops",
        "Bakers", "Barbers", "Bartenders", "Bicycle Repairers", "Billing and Posting Clerks",
        "Biochemists and Biophysicists", "Biomedical Engineers",
        "Bookkeeping, Accounting, and Auditing Clerks", "Brickmasons and Blockmasons",
        "Broadcast Technicians", "Budget Analysts", "Bus Drivers",
        "Business Operations Specialists", "Butchers and Meat Cutters",
        "Cabinetmakers and Bench Carpenters", "Camera Operators, Television, Video, and Film",
        "Cardiovascular Technologists and Technicians", "Cargo and Freight Agents",
        "Carpenters", "Cashiers", "Cement Masons and Concrete Finishers",
        "Chefs and Head Cooks", "Chemical Engineers", "Chemists", "Chief Executives",
        "Child, Family, and School Social Workers", "Chiropractors", "Civil Engineers",
        "Claims Adjusters, Examiners, and Investigators",
        "Clinical Laboratory Technologists and Technicians", "Coaches and Scouts",
        "Commercial Pilots", "Community Health Workers", "Compensation and Benefits Managers",
        "Computer and Information Systems Managers", "Computer Hardware Engineers",
        "Computer Network Architects", "Computer Programmers", "Computer Systems Analysts",
        "Conservation Scientists", "Construction Laborers", "Construction Managers",
        "Correctional Officers and Jailers", "Cost Estimators", "Counselors",
        "Court Reporters and Simultaneous Captioners", "Credit Analysts", "Curators",
        "Customer Service Representatives", "Cybersecurity Analysts", "Data Scientists",
        "Database Administrators", "Dental Assistants", "Dental Hygienists", "Dentists",
        "Detectives and Criminal Investigators", "Diagnostic Medical Sonographers",
        "Dietitians and Nutritionists", "Directors, Religious Activities and Education",
        "Disc Jockeys", "Dispatchers", "Economists", "Editors", "Education Administrators",
        "Electrical Engineers", "Electricians", "Elementary School Teachers",
        "Emergency Management Directors", "Emergency Medical Technicians and Paramedics",
        "Environmental Engineers", "Environmental Scientists and Specialists",
        "Epidemiologists", "Event Planners", "Exercise Physiologists", "Fashion Designers",
        "Film and Video Editors", "Financial Analysts", "Financial Examiners",
        "Financial Managers", "Fire Inspectors and Investigators", "Firefighters",
        "Fitness Trainers and Aerobics Instructors", "Flight Attendants", "Floral Designers",
        "Food Scientists and Technologists", "Forensic Science Technicians", "Fundraisers",
        "Funeral Attendants", "General and Operations Managers", "Genetic Counselors",
        "Geographers", "Geoscientists", "Glaziers", "Graphic Designers",
        "Hairdressers, Hairstylists, and Cosmetologists", "Health and Safety Engineers",
        "Healthcare Social Workers", "Heating, Air Conditioning, and Refrigeration Mechanics",
        "High School Teachers", "Historians", "Home Health and Personal Care Aides",
        "Human Resources Managers", "Human Resources Specialists", "Hydrologists",
        "Industrial Designers", "Industrial Engineers", "Industrial Machinery Mechanics",
        "Information Security Analysts", "Insurance Appraisers", "Insurance Sales Agents",
        "Insurance Underwriters", "Interior Designers", "Interpreters and Translators",
        "Janitors and Cleaners", "Jewelers and Precious Stone Workers", "Journalists",
        "Judges and Magistrates", "Kindergarten Teachers", "Landscape Architects", "Lawyers",
        "Librarians and Media Collections Specialists", "Licensed Practical Nurses",
        "Loan Officers", "Locksmiths and Safe Repairers", "Logisticians",
        "Machine Learning Engineers", "Machinists", "Maids and Housekeeping Cleaners",
        "Management Analysts", "Marine Engineers and Naval Architects",
        "Market Research Analysts", "Marketing Managers", "Marriage and Family Therapists",
        "Massage Therapists", "Mathematicians", "Mechanical Engineers", "Medical Assistants",
        "Medical Records Specialists", "Medical Scientists", "Microbiologists",
        "Middle School Teachers", "Millwrights", "Mining and Geological Engineers",
        "Music Directors and Composers", "Musicians and Singers",
        "Network and Computer Systems Administrators", "Nuclear Engineers",
        "Nurse Anesthetists", "Nurse Practitioners", "Nursing Assistants",
        "Occupational Health and Safety Specialists", "Occupational Therapists",
        "Opticians, Dispensing", "Optometrists", "Orthodontists",
        "Paralegals and Legal Assistants", "Parking Enforcement Workers", "Pathologists",
        "Pediatricians", "Personal Financial Advisors", "Pest Control Workers", "Pharmacists",
        "Pharmacy Technicians", "Phlebotomists", "Photographers",
        "Physical Therapist Assistants", "Physical Therapists", "Physician Assistants",
        "Physicians and Surgeons", "Physicists", "Pipefitters and Steamfitters", "Plumbers",
        "Podiatrists", "Police Officers", "Political Scientists",
        "Postal Service Mail Carriers", "Postsecondary Teachers", "Preschool Teachers",
        "Private Detectives and Investigators", "Probation Officers",
        "Producers and Directors", "Product Managers", "Property Managers", "Prosthodontists",
        "Psychiatric Technicians", "Psychiatrists", "Psychologists",
        "Public Relations Managers", "Public Relations Specialists", "Purchasing Managers",
        "Radiation Therapists", "Radiologic Technologists and Technicians",
        "Real Estate Agents and Brokers", "Receptionists and Information Clerks",
        "Recreation Workers", "Recreational Therapists", "Registered Nurses",
        "Rehabilitation Counselors", "Reporters and Correspondents", "Respiratory Therapists",
        "Restaurant Cooks", "Roofers", "Sales Engineers", "Sales Managers",
        "School Bus Drivers", "School Psychologists", "Security Guards", "Sheet Metal Workers",
        "Sheriffs and Deputy Sheriffs", "Skincare Specialists",
        "Social and Community Service Managers", "Social Workers", "Software Developers",
        "Software Quality Assurance Analysts", "Sound Engineering Technicians",
        "Special Education Teachers", "Speech-Language Pathologists", "Statisticians",
        "Structural Iron and Steel Workers", "Substance Abuse Counselors", "Surgeons",
        "Survey Researchers", "Surveyors", "Tax Examiners and Collectors", "Tax Preparers",
        "Taxi Drivers and Chauffeurs", "Technical Writers",
        "Telecommunications Equipment Installers", "Tellers",
        "Training and Development Managers", "Training and Development Specialists",
        "Travel Agents", "Urban and Regional Planners", "UX Designers", "Veterinarians",
        "Veterinary Technologists and Technicians", "Waiters and Waitresses",
        "Water Treatment Plant Operators", "Web Developers",
        "Welders, Cutters, Solderers, and Brazers", "Writers and Authors",
        "Zoologists and Wildlife Biologists",
    ];
@endphp

<div style="display:flex; flex-direction:column; align-items:center; gap:12px">
    <x-jds::sheet id="occupation-sheet" :snap-points="['355px']">
        <x-jds::sheet.trigger>
            <x-jds::button variant="secondary">Choose Occupation</x-jds::button>
        </x-jds::sheet.trigger>
        <x-jds::sheet.backdrop>
            <x-jds::sheet.content style="margin-inline:auto; max-height:95vh; max-width:420px">
                <x-jds::sheet.dialog aria-label="Choose Occupation">
                    <x-jds::sheet.handle />
                    <x-jds::sheet.body style="display:flex; flex-direction:column; flex:1; min-height:0; gap:0; overflow:hidden; padding:0">
                        <div style="padding:4px 16px 8px">
                            <x-jds::search-field variant="secondary">
                                <x-jds::search-field.group>
                                    <x-jds::search-field.search-icon />
                                    <x-jds::search-field.input id="occupation-search" aria-label="Search occupations" placeholder="Search" />
                                    <x-jds::search-field.clear-button id="occupation-clear" />
                                </x-jds::search-field.group>
                            </x-jds::search-field>
                        </div>
                        <x-jds::list-box id="occupation-list" aria-label="Occupations" style="flex:1; min-height:0; overflow-y:auto; padding:12px">
                            @foreach ($occupations as $id => $occupation)
                                <x-jds::list-box.item :id="'occupation-'.$id" style="min-height:36px">
                                    <x-jds::label>{{ $occupation }}</x-jds::label>
                                </x-jds::list-box.item>
                            @endforeach
                        </x-jds::list-box>
                        <div id="occupation-empty" hidden style="flex:1; min-height:128px; align-content:center; text-align:center; color:var(--muted); font-size:14px">
                            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                <circle cx="8.5" cy="8.5" r="5.5" /><path d="m13 13 4 4" stroke-linecap="round" />
                            </svg>
                            <p style="margin:8px 0 0">No occupations found.</p>
                        </div>
                    </x-jds::sheet.body>
                </x-jds::sheet.dialog>
            </x-jds::sheet.content>
        </x-jds::sheet.backdrop>
    </x-jds::sheet>
    <p style="margin:0; font-size:14px; color:var(--muted)">
        Selected: <span id="occupation-selected" style="font-weight:500; color:var(--foreground)"></span>
    </p>
</div>

<script>
    const sheet = document.getElementById('occupation-sheet');
    const search = document.getElementById('occupation-search');
    const clear = document.getElementById('occupation-clear');
    const list = document.getElementById('occupation-list');
    const empty = document.getElementById('occupation-empty');
    const selected = document.getElementById('occupation-selected');
    const items = new Map([...list.querySelectorAll('[role="option"]')].map(item => [item.dataset.key, item]));

    function filterOccupations() {
        const query = search.value.toLowerCase();
        let hasMatch = false;
        for (const item of items.values()) {
            item.hidden = !item.textContent.trim().toLowerCase().includes(query);
            if (!item.hidden) hasMatch = true;
        }
        list.hidden = !hasMatch;
        empty.hidden = hasMatch;
        clear.disabled = !search.value;
        clear.tabIndex = search.value ? 0 : -1;
        if (search.value) clear.removeAttribute('aria-hidden');
        else clear.setAttribute('aria-hidden', 'true');
        list.scrollTop = 0;
    }

    search.addEventListener('input', filterOccupations);
    clear.addEventListener('click', () => {
        search.value = '';
        filterOccupations();
        search.focus();
    });
    list.addEventListener('action', event => {
        selected.textContent = items.get(event.detail).textContent.trim();
        sheet.isOpen = false;
    });
    sheet.addEventListener('jds:sheet-settled', event => {
        if (!event.detail.open && search.value) {
            search.value = '';
            filterOccupations();
        }
    });
</script>

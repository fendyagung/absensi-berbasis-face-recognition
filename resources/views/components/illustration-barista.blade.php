<div {{ $attributes->merge(['class' => 'relative flex justify-center items-center w-full max-w-[280px] mx-auto select-none']) }}>
    <svg viewBox="0 0 320 220" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto drop-shadow-md">
        <!-- Counter Bar Table (Wood finish) -->
        <rect x="10" y="165" width="300" height="12" rx="4" fill="#C58F58" stroke="#8D5B29" stroke-width="2"/>
        <rect x="15" y="177" width="290" height="30" fill="#E8B07A" stroke="#8D5B29" stroke-width="2"/>

        <!-- Left Coffee Grinder Machine -->
        <g id="left-grinder">
            <!-- Hopper (top clear container) -->
            <polygon points="25,55 60,55 54,95 31,95" fill="#DCE7EE" stroke="#334155" stroke-width="2" opacity="0.85"/>
            <!-- Coffee beans inside hopper -->
            <ellipse cx="42" cy="72" rx="7" ry="5" fill="#58311B"/>
            <ellipse cx="37" cy="82" rx="6" ry="4" fill="#6B3E23"/>
            <ellipse cx="48" cy="80" rx="5" ry="4" fill="#4B2713"/>
            <rect x="23" y="50" width="39" height="7" rx="3" fill="#1E293B"/>

            <!-- Grinder Body / Engine -->
            <rect x="28" y="95" width="29" height="30" rx="3" fill="#64748B" stroke="#334155" stroke-width="2"/>
            <rect x="22" y="125" width="41" height="40" rx="4" fill="#475569" stroke="#334155" stroke-width="2"/>
            <!-- Spout and portafilter fork -->
            <rect x="36" y="132" width="13" height="18" fill="#1E293B" rx="2"/>
            <rect x="32" y="152" width="21" height="4" fill="#94A3B8"/>
            <!-- Base -->
            <rect x="18" y="160" width="49" height="6" rx="2" fill="#1E293B"/>
        </g>

        <!-- Right Coffee Grinder Machine -->
        <g id="right-grinder">
            <!-- Hopper -->
            <polygon points="260,55 295,55 289,95 266,95" fill="#DCE7EE" stroke="#334155" stroke-width="2" opacity="0.85"/>
            <!-- Coffee beans inside -->
            <ellipse cx="277" cy="72" rx="7" ry="5" fill="#58311B"/>
            <ellipse cx="272" cy="82" rx="6" ry="4" fill="#6B3E23"/>
            <ellipse cx="283" cy="80" rx="5" ry="4" fill="#4B2713"/>
            <rect x="258" y="50" width="39" height="7" rx="3" fill="#1E293B"/>

            <!-- Grinder Body -->
            <rect x="263" y="95" width="29" height="30" rx="3" fill="#64748B" stroke="#334155" stroke-width="2"/>
            <rect x="257" y="125" width="41" height="40" rx="4" fill="#475569" stroke="#334155" stroke-width="2"/>
            <!-- Spout -->
            <rect x="271" y="132" width="13" height="18" fill="#1E293B" rx="2"/>
            <rect x="267" y="152" width="21" height="4" fill="#94A3B8"/>
            <!-- Base -->
            <rect x="253" y="160" width="49" height="6" rx="2" fill="#1E293B"/>
        </g>

        <!-- Central Barista Character -->
        <g id="barista">
            <!-- Torso: White Shirt & Black Vest -->
            <!-- White shirt back/shoulders -->
            <path d="M 125 105 L 120 166 L 200 166 L 195 105 Z" fill="#F8FAFC" stroke="#0F172A" stroke-width="2"/>
            
            <!-- Black Barista Vest -->
            <path d="M 130 110 L 132 166 L 152 166 L 148 116 Z" fill="#1E293B" stroke="#0F172A" stroke-width="1.5"/>
            <path d="M 190 110 L 188 166 L 168 166 L 172 116 Z" fill="#1E293B" stroke="#0F172A" stroke-width="1.5"/>
            
            <!-- Tie / Collar -->
            <polygon points="152,106 160,118 168,106" fill="#F8FAFC" stroke="#0F172A" stroke-width="1.5"/>
            <polygon points="157,118 163,118 162,142 160,147 158,142" fill="#0F172A"/>

            <!-- Head & Neck -->
            <rect x="153" y="86" width="14" height="20" fill="#FCD34D" stroke="#0F172A" stroke-width="1.5"/>
            <!-- Face shape -->
            <ellipse cx="160" cy="74" rx="20" ry="21" fill="#FDE68A" stroke="#0F172A" stroke-width="2"/>
            <!-- Blush cheeks -->
            <circle cx="148" cy="79" r="3.5" fill="#F87171" opacity="0.5"/>
            <circle cx="172" cy="79" r="3.5" fill="#F87171" opacity="0.5"/>
            <!-- Eyes (smiling/focused) -->
            <ellipse cx="152" cy="73" rx="2.2" ry="2.2" fill="#1E293B"/>
            <ellipse cx="168" cy="73" rx="2.2" ry="2.2" fill="#1E293B"/>
            <!-- Nose & Smile -->
            <path d="M 159 74 L 160 77" stroke="#92400E" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M 156 81 Q 160 84 164 81" stroke="#92400E" stroke-width="1.5" fill="none" stroke-linecap="round"/>

            <!-- Hair (Cute black bob haircut with neat bangs) -->
            <path d="M 137 72 C 137 50, 183 50, 183 72 C 185 86, 178 95, 178 95 C 178 95, 176 83, 176 80 C 176 80, 168 76, 160 76 C 152 76, 144 80, 144 80 C 144 83, 142 95, 142 95 C 142 95, 135 86, 137 72 Z" fill="#0F172A" stroke="#0F172A" stroke-width="2"/>
            <!-- Bangs -->
            <path d="M 143 65 Q 153 71 160 67 Q 167 71 177 65" stroke="#0F172A" stroke-width="2" fill="#0F172A"/>

            <!-- Left Arm & Hand pouring Milk Pitcher -->
            <path d="M 125 110 Q 115 130 135 142" stroke="#F8FAFC" stroke-width="10" stroke-linecap="round" fill="none"/>
            <path d="M 125 110 Q 115 130 135 142" stroke="#0F172A" stroke-width="12" stroke-linecap="round" fill="none" opacity="0.15"/>
            <!-- Pitcher (Stainless Steel) -->
            <g transform="translate(136, 126) rotate(35)">
                <path d="M 0 0 L 16 0 L 14 26 L -2 26 Z" fill="#CBD5E1" stroke="#334155" stroke-width="1.5"/>
                <!-- Pitcher handle -->
                <path d="M -2 4 C -9 6, -9 20, -2 22" stroke="#475569" stroke-width="2.5" fill="none"/>
                <!-- Spout & Milk stream -->
                <polygon points="16,0 21,3 16,6" fill="#94A3B8"/>
            </g>

            <!-- White Milk Stream pouring into cup -->
            <path d="M 152 143 Q 157 151 159 156" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>

            <!-- Right Hand holding/stabilizing Cup -->
            <path d="M 195 110 Q 200 135 182 150" stroke="#F8FAFC" stroke-width="10" stroke-linecap="round" fill="none"/>
            <path d="M 195 110 Q 200 135 182 150" stroke="#0F172A" stroke-width="12" stroke-linecap="round" fill="none" opacity="0.15"/>
            <!-- Hand skin -->
            <circle cx="178" cy="154" r="5" fill="#FDE68A"/>

            <!-- Coffee Cup on Saucer -->
            <ellipse cx="160" cy="165" rx="16" ry="4" fill="#E2E8F0" stroke="#475569" stroke-width="1.5"/>
            <!-- Cup Body -->
            <path d="M 148 152 L 172 152 L 168 163 L 152 163 Z" fill="#FFFFFF" stroke="#334155" stroke-width="1.5"/>
            <!-- Coffee Latte surface -->
            <ellipse cx="160" cy="153" rx="10" ry="2.5" fill="#78350F"/>
            <!-- Latte Art Heart/Rosetta inside cup -->
            <path d="M 159 153 C 158 151.5 156 151.5 156 153 C 156 154 159 155 159 155 C 159 155 162 154 162 153 C 162 151.5 160 151.5 159 153 Z" fill="#FEF3C7"/>
        </g>

        <!-- Scattered Coffee Beans on Table -->
        <g id="beans">
            <!-- Bean 1 -->
            <ellipse cx="95" cy="170" rx="4.5" ry="3" fill="#451A03" transform="rotate(-15, 95, 170)"/>
            <line x1="92" y1="170" x2="98" y2="170" stroke="#78350F" stroke-width="1" stroke-linecap="round"/>
            
            <!-- Bean 2 -->
            <ellipse cx="106" cy="172" rx="4" ry="2.8" fill="#3B1705" transform="rotate(25, 106, 172)"/>
            
            <!-- Bean 3 on right -->
            <ellipse cx="220" cy="171" rx="4.5" ry="3" fill="#451A03" transform="rotate(20, 220, 171)"/>
            <line x1="217" y1="171" x2="223" y2="171" stroke="#78350F" stroke-width="1" stroke-linecap="round"/>
        </g>
    </svg>
</div>

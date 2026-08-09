<?php
include("../includes/db.php");
include("../includes/header.php");
?>

<style>
/* ── ANTI-HORIZONTAL SCROLL AND CORE LAYOUT ── */
html, body {
    max-width: 100%;
    overflow-x: hidden; /* Hard safety block keeping components from shifting layout bounds */
}

.main-container {
    display: flex;
    width: 100%;
    max-width: 100%;
    min-height: calc(100vh - 60px);
    background-color: #f1f5f9;
    box-sizing: border-box;
}

.content {
    flex: 1;
    padding: 40px 20px;
    min-width: 0; /* Safeguards parental dimensions from bursting on deep rendering levels */
    max-width: 100%;
    box-sizing: border-box;
}

/* ── CENTRAL SYLLABUS PANEL ── */
.syllabus-box {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    background: #ffffff;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0px 10px 30px rgba(15, 23, 42, 0.06);
    box-sizing: border-box;
}

/* ── HEADER STYLING ── */
.syllabus-header {
    text-align: center;
    margin-bottom: 35px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 25px;
}

.syllabus-header h2 {
    font-size: 28px;
    color: #0f172a;
    margin: 0 0 10px 0;
    font-weight: 700;
}

.syllabus-header p {
    font-size: 15px;
    color: #64748b;
    margin: 0;
}

/* ── SYLLABUS LIST SECTIONS ── */
.section-title {
    font-size: 20px;
    color: #1e293b;
    border-left: 5px solid #2563eb;
    padding-left: 12px;
    margin: 35px 0 20px 0;
    font-weight: 600;
    text-align: left;
}

.nepali-meta-box {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    padding: 20px;
    border-radius: 10px;
    text-align: left;
    font-size: 15px;
    line-height: 1.8;
    color: #334155;
    margin-bottom: 30px;
    box-sizing: border-box;
}

/* ── OVERFLOW INTERFACE PROTECTION LAYERS ── */
.table-overflow-wrapper {
    width: 100%;
    overflow-x: auto; /* Contains cell spilling securely within the panel element card boundary */
    -webkit-overflow-scrolling: touch;
    margin: 20px 0;
    box-sizing: border-box;
}

.scheme-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 14px;
    min-width: 850px; /* Locks clear layout dimensions when parsed over screen reductions */
}

.scheme-table th {
    background: #f1f5f9;
    color: #1e293b;
    font-weight: 600;
    padding: 12px 16px;
    border: 1px solid #e2e8f0;
}

.scheme-table td {
    padding: 14px 16px;
    border: 1px solid #e2e8f0;
    color: #475569;
    vertical-align: top;
}

.scheme-table tr:nth-child(even) {
    background: #fafafa;
}

/* ── DIRECTIVES & EXAM INTERNAL PROVISIONS ── */
.proviso-list {
    background: #fffbeb;
    border-left: 4px solid #d97706;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
    text-align: left;
    box-sizing: border-box;
}
.proviso-list ul { margin: 0; padding-left: 20px; }
.proviso-list li { color: #b45309; font-size: 14px; margin-bottom: 8px; line-height: 1.6; }

/* ── GRID SYLLABUS EXPANSION MAPS ── */
.chapter-accordion {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 15px;
    overflow: hidden;
    text-align: left;
    box-sizing: border-box;
}

.chapter-header {
    background: #f8fafc;
    padding: 16px 20px;
    font-size: 16px;
    font-weight: 600;
    color: #0f172a;
    border-bottom: 1px solid #e2e8f0;
}

.chapter-body {
    padding: 20px;
    background: #ffffff;
}

.chapter-body ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.chapter-body li {
    padding: 10px 14px;
    background: #f8fafc;
    margin-bottom: 8px;
    border-radius: 6px;
    border-left: 3px solid #64748b;
    font-size: 14px;
    color: #334155;
}

.chapter-body li:last-child {
    margin-bottom: 0;
}

/* ── LAYOUT SCREEN BREAKPOINTS ── */
@media screen and (max-width: 992px) {
    .main-container {
        flex-direction: column; /* Collapses sidebar grid nicely on multi-tier mobile monitors */
    }
}

@media screen and (max-width: 768px) {
    .content {
        padding: 20px 10px;
    }
    .syllabus-box {
        padding: 25px 15px;
    }
    .syllabus-header h2 {
        font-size: 22px;
    }
    .section-title {
        font-size: 18px;
        margin: 25px 0 15px 0;
    }
}
</style>

<div class="main-container">

    <?php include("../includes/sidebar.php"); ?>

    <div class="content">
        <div class="syllabus-box">
            
            <div class="syllabus-header">
                <h2>Official Exam Syllabus</h2>
                <p>Detailed structural guidelines, examination schemes, and criteria specified by Public Service Commission</p>
            </div>

            <!-- LOK SEWA METADATA BLOCK -->
            <div class="nepali-meta-box">
                <strong>लोक सेवा आयोग</strong><br>
                नेपाल इन्जिनियरिङ्ग सेवा, सर्भे समूह, राजपत्र अनंकित द्वितीय श्रेणी, अमिन पदको खुला र आन्तरिक प्रतियोगितात्मक परीक्षाको पाठ्यक्रम।<br>
                यस पाठ्यक्रम योजनालाई दुई चरणमा विभाजन गरिएको छ:<br>
                • <strong>प्रथम चरण:</strong> लिखित परीक्षा (Written Examination) — पूर्णाङ्क: २००<br>
                • <strong>द्वितीय चरण:</strong> अन्तर्वार्ता (Interview) — पूर्णाङ्क: ३०
            </div>

            <div class="syllabus-section">
                <div class="section-title">प्रथम चरण: लिखित परीक्षा (Examination Scheme)</div>
                
                <!-- Structural local protection container wrapping table data loops -->
                <div class="table-overflow-wrapper">
                    <table class="scheme-table">
                        <thead>
                            <tr>
                                <th>पत्र</th>
                                <th>विषय</th>
                                <th>पूर्णाङ्क</th>
                                <th>उत्तीर्णाङ्क</th>
                                <th>परीक्षा प्रणाली</th>
                                <th>प्रश्न संख्या × अङ्क</th>
                                <th>समय</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td rowspan="2"><strong>प्रथम</strong></td>
                                <td>सामान्य ज्ञान र सार्वजनिक व्यवस्थापन (General Awareness & Public Management)</td>
                                <td rowspan="2">100</td>
                                <td rowspan="2">40</td>
                                <td rowspan="2">वस्तुगत बहुवैकल्पिक (Objective MCQs)</td>
                                <td>२० प्रश्न × २ अङ्क = ४० अङ्क</td>
                                <td rowspan="2">४५ मिनेट</td>
                            </tr>
                            <tr>
                                <td>सेवा सम्बन्धित कार्य–ज्ञान (Job Based Knowledge)</td>
                                <td>३० प्रश्न × २ अङ्क = ६० अङ्क</td>
                            </tr>
                            <tr>
                                <td><strong>द्वितीय</strong></td>
                                <td>सेवा सम्बन्धित कार्य–ज्ञान (Job Based Knowledge)</td>
                                <td>100</td>
                                <td>40</td>
                                <td>विषयगत संक्षिप्त/लामो उत्तर (Subjective)</td>
                                <td>१२ प्रश्न × ५ अङ्क<br>४ प्रश्न × १० अङ्क</td>
                                <td>२ घण्टा १५ मिनेट</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- EXAMINATION RULES/CRITERIA -->
            <div class="proviso-list">
                <strong>द्रष्टव्य / Important Directives:</strong>
                <ul>
                    <li>वस्तुगत बहुवैकल्पिक (MCQ) परीक्षामा गलत उत्तर दिएमा प्रत्येक गलत उत्तर वापत <strong>२० प्रतिशत (20%)</strong> अङ्क कट्टा गरिनेछ।</li>
                    <li>बहुवैकल्पिक परीक्षामा उत्तर लेख्दा अङ्ग्रेजी ठूलो अक्षर <strong>(Capital Letters: A, B, C, D)</strong> मा मात्र लेख्नुपर्नेछ। साना अक्षर (a, b, c, d) लेखेमा उत्तरपुस्तिका रद्द हुनेछ।</li>
                    <li>वस्तुगत परीक्षामा कुनै पनि प्रकारको क्याल्कुलेटर (Calculator) प्रयोग गर्न पाइने छैन।</li>
                    <li>पाठ्यक्रममा परेका कानुन, ऐन, नियम तथा नीतिहरू परीक्षाको मिति भन्दा ३ महिना अगाडि सम्म संशोधन भएका रूपमा कायम रहेकालाई पाठ्यक्रममा परेको सम्झनुपर्दछ।</li>
                </ul>
            </div>

            <!-- CURRICULUM CHAPTER STRUCTURES -->
            <div class="section-title">Detailed Course Contents Map</div>

            <!-- CHAPTER 1 -->
            <div class="chapter-accordion">
                <div class="chapter-header">
                    <span>Chapter 1: Surveying Methodology & Mapping</span>
                </div>
                <div class="chapter-body">
                    <ul>
                        <li>1.1 Introduction of Surveying (Basic Principles & Terms)</li>
                        <li>1.1.3 मापक (Scale Frameworks)</li>
                        <li>1.1.4 Linear and Angular Measurements</li>
                        <li>1.1.6 & 1.1.7 Errors and Their Structural Corrections</li>
                        <li>1.2 Chain Survey (Introduction, Terms, Methods & Obstacles)</li>
                        <li>1.3 Tacheometry (Uses, System Dynamics, Advantages & Drawbacks)</li>
                        <li>1.4 Plane Table Surveying (Accessories, Telescopic Alidade, Methods)</li>
                        <li>1.5 Mapping (Elements, Symbolizations, Reference & Grid Profiles)</li>
                    </ul>
                </div>
            </div>

            <!-- CHAPTER 2 -->
            <div class="chapter-accordion">
                <div class="chapter-header">
                    <span>Chapter 2: Legislations, Cadastral Survey and Land Records</span>
                </div>
                <div class="chapter-body">
                    <ul>
                        <li>कित्ता नापी र जग्गा वर्गीकरण (Cadastral Survey & Land Classification)</li>
                        <li>सिमाना र कित्ताकाट व्यवस्थापन (Boundary Adjustments & Parcel Subdivision)</li>
                        <li>जग्गा विवरणको संभार तथा जग्गा प्रशासनमा समस्या र सुधारका सुझावहरू</li>
                        <li>जग्गा (नाप जाँच) ऐन, २०१९ र नियमावली, २०५८</li>
                        <li>जग्गा नापी जाँच तथा नक्सा श्रेस्ता अध्यावधिक सम्बन्धी निर्देशिका, २०८१</li>
                        <li>मालपोत ऐन, २०३४ र मालपोत नियमावली, २०३६ (जग्गा दर्ता र नक्सा स्रेस्ता)</li>
                        <li>स्थानीय सरकार सञ्चालन ऐन, २०७४ मा जग्गा जमीन सम्बन्धी व्यवस्था</li>
                        <li>2.2.5 Land Record Management Using GIS/LIS, NeLIS, and MeroKitta</li>
                    </ul>
                </div>
            </div>

            <!-- CHAPTER 3 -->
            <div class="chapter-accordion">
                <div class="chapter-header">
                    <span>Chapter 3: Mathematics and Instruments</span>
                </div>
                <div class="chapter-body">
                    <ul>
                        <li>Units and Structural Conversions</li>
                        <li>Trigonometrical Functions, Triangle Solutions & Circular Measures</li>
                        <li>Height and Distance Computations</li>
                        <li>Coordinate Systems & Distance Calculations (2D Coordinates)</li>
                        <li>Measurement of Irregular Surface Area (Numerical & Graphical Methods)</li>
                        <li>Instrument Profiles: Theodolite (Functions, Errors & Adjustments)</li>
                        <li>Instrument Profiles: Level (Types, Maintenance & Errors)</li>
                        <li>Instrument Profiles: Total Station (Operations, Care & Data Download)</li>
                        <li>Instrument Profiles: Telescopic Alidade (H & V Scale Computations)</li>
                    </ul>
                </div>
            </div>

            <!-- CHAPTER 4 -->
            <div class="chapter-accordion">
                <div class="chapter-header">
                    <span>Chapter 4: Control Survey & Global Systems</span>
                </div>
                <div class="chapter-body">
                    <ul>
                        <li>कम्पास सर्भेक्षण (Compass Surveying: Meridians, Bearings & Corrections)</li>
                        <li>Traverse and Triangulation (Principles, Computations & Adjustments)</li>
                        <li>Triangulation Instruction Book (१९७६ ए.डी.) मुख्य प्रावधानहरू</li>
                        <li>Description Card (D-Card) Preparation (Importance & Field Application)</li>
                        <li>GNSS (Global Navigation Satellite System: GPS, GLONASS, Galileo, BeiDou)</li>
                        <li>Levelling Systems (Bench Marks, MSL, Rise & Fall / HI Methods)</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>
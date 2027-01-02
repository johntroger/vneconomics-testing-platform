const e=`**Cloud Creek** is a fictional vegetable cooperative used throughout the course: 62 households, Director Lanh, and four students, Vy, Duc, An and My, doing their project. The survey, orders and income files were simulated by computer for practice. Only digital_share.csv holds real figures from the statistics office.

## 1. Four data files

| File | Content | Used in lessons |
| :--- | :--- | :---: |
| [survey.csv](https://staging-store.vneconomics.com/assets/depj01/survey.csv) | 240 people asked about vegetable boxes | 3.4 |
| [pilot_orders.csv](https://staging-store.vneconomics.com/assets/depj01/pilot_orders.csv) | Boxes sold in 16 weeks | 5.2 |
| [farm_income.csv](https://staging-store.vneconomics.com/assets/depj01/farm_income.csv) | Monthly income of 62 households, before and after | 4.3 |
| [digital_share.csv](https://staging-store.vneconomics.com/assets/depj01/digital_share.csv) | Digital share of GDP, 2020 to 2025 | 1.2, 5.1 |

## 2. Data dictionary

| Column | Meaning |
| :--- | :--- |
| segment | Group: family, office, student |
| weekly_veg_spend_k | Weekly spending on vegetables, VND thousand |
| interest_1to5 | Interest, from 1 to 5 |
| max_price_k | Highest acceptable price of a box, VND thousand |
| main_concern | Main worry: safety, price, delivery_time, too_much_food |
| prepaid_trial | Paid ahead for the trial: 1 yes, 0 no |
| group | pilot (24 trial households) or other (38 others) |
| income_before_m, income_after_m | Monthly income before and after the trial, VND million |
| boxes, note | Boxes sold that week; note, storm where it applies |

## 3. The known numbers

Check all your work and every AI answer against this table.

| Figure | Value | Lesson |
| :--- | ---: | :---: |
| Digital value added in GDP, 2025 | 14.02% | 1.2 |
| Interested (4 or more) / accept 189 / paid ahead | 145 / 104 / 24 | 3.4 |
| Price, variable cost, contribution of a box (VND thousand) | 189 / 125 / 64 | 3.5 |
| Fixed costs a month (VND million) | 32 | 3.5 |
| Break-even, boxes a month | 500 | 3.5 |
| Effect on household income (VND million a month) | 0.9 | 4.3 |
| Forecast error, last four weeks | 10.5% | 5.2 |
| NPV low / middle / high (VND million) | -129 / 291 / 653 | 5.3 |
| Critical path, weeks | 8 | 5.4 |
| Scores of options A / B / C | 2.45 / 3.30 / 4.15 | 6.3 |

## 4. Formula sheet

| Name | Formula | Lesson |
| :--- | :--- | :---: |
| Value added | Revenue - purchased inputs | 1.2 |
| Contribution | Price - variable cost | 3.5 |
| Break-even point | Fixed costs / contribution | 3.5 |
| Double difference | (after - before) project group - (after - before) comparison group | 4.3 |
| Percentage error | Gap / actual value, then the mean | 5.2 |
| NPV | Sum of year t cash flow / (1 + r) to the power t, minus capital | 5.3 |
| Weighted score | Sum of weight × score | 6.3 |`,t="The page of the [statistics office](https://www.nso.gov.vn/tin-tuc-thong-ke/2026/01/thong-cao-bao-chi-ty-trong-gia-tri-tang-them-cua-kinh-te-so-trong-gdp-grdp-giai-doan-2021-2025/) is the original source of the 14.02% figure. As you read, look for three things: how the core and the digitalized part differ, which group your province falls into, and why the share was almost flat in 2022 and 2023. Then ask: what does this number tell you about a small cooperative, and what does it not?",n=`> Lesson question: **if technology is so useful, why do firms wait for support instead of just doing it?**

After this lesson, you can match a technology policy with the market problem it tries to fix *(CLO1, CLO3)*.

## 1. Three market gaps

| Problem | What happens | Usual tool |
| :--- | :--- | :--- |
| Benefits spill over to others | Firms fear trained staff will leave, so all train too little | Training subsidies, open materials |
| Shared infrastructure | No firm wants to pay for what rivals also use | Digital ID, payment standards, open data |
| A platform too strong | Sellers cannot leave, one side sets the rules | Transparency rules, bans on discrimination |

The syllabus calls this "policy implications". Put simply: **read research on technology, then ask what the state should do, and what it should leave alone**.

## 2. What Vietnam is doing

Decision 1033/QD-TTg of 2026 sets the program for the digital economy and digital society from 2026 to 2030. Some targets: a digital economy of about 30% of GDP; at least 500,000 small and medium firms helped to go digital; more than 70% of adults with a personal digital or electronic signature. Article 37 of the Law on Digital Transformation has the state give financial and other support to small and medium firms. Article 38 requires platform owners to publish their rules and terms of use.

> [!EXAMPLE] Example 4: When the shared gain beats the private gain
> **Data:** a training course costs VND 20 million. The firm gets back 15 million while trainees and others gain another 12 million.
>
> **Sum:** the firm's sum: 15 - 20 = -5, so it does not train. For society: 15 + 12 - 20 = 7, so it should happen. Support of 5 to 7 million is reasonable; 12 million is waste.
>
> **Conclusion:** good policy pays only the missing part. A request for support must show the benefit that flows to others.

> [!TIP] Ask "what if there were no policy?"
> If firms would do it anyway, the support is only a gift. This is the question panels ask most about proposals.

> [!NOTE] Vietnam perspective
> Going from 14.02% to 30% in five years is a very high target. Chapter 5 works out how much faster than GDP the digital economy must grow each year to reach it.

> [!WARNING] A common mistake
> Writing "the state should pay more attention". Nobody can act on that. Write which agency, does what, for whom, by when.

> Source: Decision 1033/QD-TTg as reported by Bao Dau tu on 12/6/2026; Law 148/2025/QH15, Articles 37 and 38. The training example uses assumed figures.`,o="Core of the digital economy",s="Making the technology: electronics, telecoms, software, data services.",a="Value added",i="Vietnam's digital share in 2025",r="Total value of goods sold through platforms; not directly comparable with GDP.",h="Spillover benefits, shared infrastructure, a platform too strong.",l="Industry knowledge, experience, skills, originality.",c="A good project question",d="A supermarket ordering with data",u="A bank opening accounts online",m="GDP is the sum of value added, so only the same kind of measure can be divided by it.",p="About 60%",f="Firms train too little in digital skills for fear staff will leave. What problem is this?",g="VND 20 million",w="VND 5 million",y="The firm is short by 20 - 15 = 5. Filling that gap is enough for it to act.",b="Every blockage is information not reaching the right people",v="Which topic is best written for a nine-week project?",k="Cut late deliveries at laundry X by 30% in 3 months with booked time slots",T='Your topic scores 3.6 overall but only 1 on "skills". What should you do?',x="Drop that test",A="An average hides the weak spot. If four people cannot do it, the other scores will not help.",C=`> Lesson question: **Vietnam's digital economy is 14% and China's 10.5%, so are we ahead?**

After this lesson, you can put countries' figures on one ruler before drawing conclusions *(CLO1, CLO2)*.

## 1. One country, two figures

| Country | Share of GDP | Year | What is counted |
| :--- | :---: | :---: | :--- |
| Vietnam | 14.02% | 2025 | Core 8.42% plus digitalized 5.6% |
| Singapore | 18.6% | 2024 | Official figure, up from 14.9% in 2019 |
| China, narrow | 10.5% | 2024 | Core industries only |
| China, broad | 35% | 2025 | About 49 trillion yuan, including spillovers to other industries |
| India | 8.5% | 2019 | Share of gross value added, not GDP |

The same country can show **10.5% or 35%**, depending on a narrow or broad count. To compare Vietnam with China's narrow figure you must use 8.42%, not 14.02%. The answer then flips.

> [!EXAMPLE] Example 1: Who is moving faster?
> **Data:** Singapore from 14.9% (2019) to 18.6% (2024). Vietnam from 12.66% (2020) to 14.02% (2025).
>
> **Sum:** over 5 years Singapore gained 3.7 percentage points, or 0.74 a year. Vietnam gained 1.36, or 0.27 a year.
>
> **Conclusion:** comparing **the change within each country** is safer than comparing levels, since each country keeps its own ruler over time.

## 2. Four lines every comparison table needs

1. Definition: narrow or broad.
2. Denominator: GDP or gross value added.
3. Year: note it when more than two years apart.
4. Publisher: statistics office, ministry or consultancy.

> [!TIP] Choose countries by your question
> A project on rural payments should look at India rather than Singapore. The richest country is rarely the closest lesson.

> [!NOTE] Vietnam perspective
> Comparison is hard even inside the country: in 2025 the digital share of provincial output was 46.30% in Bac Ninh, 17.34% in Ha Noi and 13.43% in Ho Chi Minh City. Bac Ninh is high because of large electronics plants, not because its shops are more digital.

> [!WARNING] A common mistake
> Ranking countries with figures from five different articles. The table looks neat, but every row measures something else.

> Source: National Statistics Office 5/1/2026; IMDA Singapore 6/10/2025; National Bureau of Statistics of China 30/12/2025; report quoted by CCTV+ 25/7/2026; IMF WP/23/78 (India).`,D=`> Lesson question: **shared rails laid by the state or private rails laid by firms: which serves small players better?**

After this lesson, you can compare two paths of digital growth by cost, speed and control over data *(CLO1, CLO2)*.

## 1. India: public rails

India built three shared layers: the Aadhaar identity, UPI instant payments and consent-based data sharing. Banks, wallets and shops all run on the same rails. In January 2026 UPI handled 21.70 billion transactions. An IMF paper reports government estimates that paying benefits straight into accounts had saved a cumulative **1.14% of GDP** by March 2021. It also warns that this effect is hard to separate from other changes.

> [!EXAMPLE] Example 4: When opening an account costs almost nothing
> **Data:** the IMF cites a study: verifying a customer fell from 1,000 rupees to 5 with digital identity. Suppose a small account earns 60 rupees a year.
>
> **Sum:** before: 1,000 / 60 = 16.7 years to pay back. After: 5 / 60 = 0.08 years, about 1 month.
>
> **Conclusion:** poor customers used to be refused because of cost, not malice. Cheap infrastructure turns them into customers.

## 2. China: big platforms first

In China, private companies built markets, payments and delivery very fast, and the state tightened rules later. Core industries reached about 14 trillion yuan in 2024, or 10.5% of GDP, up from 9.9% in 2023. Many villages came to specialize in online selling around one product: a few households began, neighbors followed, and packers and trucks came after.

| | Public rails | Big private platforms |
| :--- | :--- | :--- |
| Who pays to build | Public budget, very low fees | Investors, fees later |
| Speed | Slow at first, wide later | Fast where there is profit |
| Data | Users consent each time | Stays in the platform |
| Main risk | Upkeep money, identity leaks | Dependence, rising fees |

> [!EXAMPLE] Example 5: What Cloud Creek takes from both
> **Case:** selling on a big platform brings buyers at once but not their contact list. Building everything alone is slow and costly.
>
> **Conclusion:** use existing rails (payment codes, messaging) for what anyone can do, and keep the most precious part: consenting customers and their order history.

> [!TIP] Ask three questions about rails
> Who laid the rails, who sets the fare, and what can you take when you leave?

> [!NOTE] Vietnam perspective
> Vietnam mixes both: interoperable payment codes shared by banks, while e-commerce is concentrated on a few platforms. In your project, state which rails your firm is standing on.

> [!WARNING] A common mistake
> Calling a country a success and crediting it all to technology. Income, roads and schooling changed over the same years.

> Source: IMF WP/23/78, Stacking up the Benefits; Press Information Bureau of India 6/3/2026; National Bureau of Statistics of China 30/12/2025. The 60 rupees are assumed.`,j=`> Lesson question: **ten articles give the same number, so is it ten times as reliable?**

After this lesson, you can check a source in five minutes, build a literature matrix and write a research gap *(CLO1, CLO4)*.

## 1. Read sideways before reading deep

Reading sideways means leaving the page, opening new tabs and seeing **what others say about that source**. Three steps in five minutes:

1. Who wrote it and how do they earn a living? A software seller's report on the benefits of software needs a second source.
2. Where is the original number? Trace it to whoever measured it.
3. Has anyone reached a different number, and why?

> [!EXAMPLE] Example 7: Ten articles, one source
> **Data:** My collects 10 articles on the 14.02% digital share. 9 quote the statistics office release, 1 gives no source.
>
> **Sum:** the number of independent sources is 1, not 10.
>
> **Conclusion:** cite the original release in your project. It has the method and limits that the articles leave out.

## 2. A six-column matrix

| Source | Question | Data | Method | Result | Not answered |
| :--- | :--- | :--- | :--- | :--- | :--- |
| Vu Huynh Quoc (2025) | Does ICT raise provincial productivity? | Vietnamese provinces, 2010 to 2022 | Dynamic panel | Yes, more where governance is better | What do small farms gain? |
| CSIRO (2021) | What does technology add to growth? | Firm surveys 2001 to 2019 | Productivity breakdown | Technology adoption is a large part | Why do many use it inefficiently? |

Read the last column from top to bottom and you have the gap. Write it in three sentences: **what is known; what is not; why that unknown blocks a decision of this firm**.

> [!EXAMPLE] Example 8: The gap in Vy's group
> **Written:** studies link ICT with higher productivity across provinces. It is unclear whether small households in a cooperative earn more when selling directly through digital channels. Without knowing, Cloud Creek cannot decide on spending VND 180 million.
>
> **Conclusion:** a good gap leads straight to something to measure. Chapter 4 measures exactly this.

> [!TIP] Record the source as you copy
> Each note carries author, year, page, link and date seen. Finding sources again in week 8 costs many times more.

> [!NOTE] Vietnam perspective
> Open the originals first: nso.gov.vn (statistics), congbao.chinhphu.vn (legal texts), the site of the ministry in charge. AI may suggest keywords, but every document it names must be opened and really read.

> [!WARNING] A common mistake
> Writing "no research exists on this". It usually means you have not looked enough. Say where you searched and with which keywords.

## Exercises and self-check

1. Choose two countries for your topic and fill in the four-column test. Underline the conditions we lack.
2. One country's digital share rises from 8.0% to 11.0% in 6 years, another's from 15.0% to 17.0% in 4. Which gains more per year?
3. Build a six-column matrix with five real sources and write the gap in three sentences.

> [!NOTE] Answers
> Question 2: equal, both 0.5 percentage points a year. Question 1 passes when each country has at least one thing that "cannot be brought home". Question 3 passes when the gap ties to a decision of the firm.

> Source: Vu Huynh Quoc, Competitiveness Review 36(4), abstract read; CSIRO (2021), summary report. The article count in the example is assumed.`,E="Before comparing two countries",N="One country, counted narrowly (core) and broadly.",q="Access and use",W="Digital public infrastructure",I="Four-column test",P="What they did, thanks to what, what we lack, what small test.",L="What is known, what is not, why that blocks a decision.",S="One of them is made up",V="To compare Vietnam's core with China's core of 10.5%, which 2025 figure should you use?",O="8.42%",z="46.30%",M="A beautiful website",R="Advertising",B="Neither",G="What is the main difference between public rails and big private platforms?",F="Public rails are always faster",X="A group wants to bring the online-selling village to a fresh vegetable area. Which step makes most sense?",H="Copy it exactly, as it worked",Q="Dry goods travel, fresh greens do not. A small test shows which part still holds.",U="This topic is very important and urgent",_=`> Lesson question: **145 of 240 people say they like the box, so should you prepare 145 boxes?**

After this lesson, you can design survey questions with little bias and estimate demand from behavior, not praise *(CLO2, CLO4)*.

## 1. A funnel from words to deeds

Vy's group asked 240 people in one district: 130 families, 74 office workers, 36 students. The file survey.csv is on the "data and known numbers" page.

| Level | People | Share |
| :--- | ---: | ---: |
| Say they like it a lot (4 or 5) | 145 | 60% |
| Accept a price of VND 189 thousand or more | 104 | 43% |
| Both like it and accept the price | 65 | 27% |
| Pay in advance for a trial box | 24 | 10% |

From 60% down to 10%. Nobody lied: people are **polite** to students. The number for planning capacity is 24, not 145.

> [!EXAMPLE] Example 7: Choosing customers with a cross table
> **Data:** paid in advance: 10 of 130 families, 12 of 74 office workers, 2 of 36 students.
>
> **Sum:** 10 / 130 = 7.7%; 12 / 74 = 16.2%; 2 / 36 = 5.6%.
>
> **Conclusion:** offices are fewer but twice as likely to pay, and they receive goods in one place. The group makes offices its first customer.

> [!EXAMPLE] Example 8: Which price brings in most?
> **Data:** people accepting: 162 at VND 169 thousand, 104 at 189, 58 at 209. Cost per box 125.
>
> **Sum:** 162 × 44 = 7,128; 104 × 64 = 6,656; 58 × 84 = 4,872, in VND thousand.
>
> **Conclusion:** 169 earns 7% more but needs 56% more boxes packed and delivered. Cloud Creek's truck and staff cannot manage that, so the group chooses 189 and writes down why.

## 2. Asking with less bias

| Biased question | Better question |
| :--- | :--- |
| Would you like clean, healthy vegetables? | Where did you buy vegetables last week, and for how much? |
| Would you use this service? | Will you order a box for this Friday now? |

> [!TIP] Try the form on five people
> Ask them to think aloud while answering. Two confusing questions will show up in ten minutes.

> [!NOTE] Vietnam perspective
> Names, phone numbers and addresses are personal data under the Law on Personal Data Protection, No. 91/2025/QH15. State the purpose, ask for consent, collect only what you need and delete it when the project ends. The course file holds codes, not names.

> [!WARNING] A common mistake
> Asking only friends and then writing "Vietnamese consumers". State exactly who answered, where and how many.

> Source: the file survey.csv was simulated for this course; Law 91/2025/QH15.`,Y="Harmful if wrong and still unsure: test it first.",$="Economies of scale",J="Contribution",K="Price minus the variable cost of one unit.",Z="Because the group need not follow it",ee="Because it may be wrong and needs testing",te="Cross-subsidy",ne="Outcome",oe="Main driver",se="Data source",ae="A project has positive contribution yet loses money each month. Which explanation is right?",ie="There are no fixed costs",re="About 90%",he='Puts the slogan "for a green planet" on page one',le=`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, suggest interview questions, check spreadsheet formulas and spelling. Minutes, collected data and comments must be the group's own work. Never put names, phone numbers or private matters of the people you ask into an AI tool. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 4 to 5, from week 1 to week 9. This is the **working file** of your project: from idea through data to plan *(CLO2, CLO4, CLO5)*:

| Week | Add to the file | Based on lessons |
| :---: | :--- | :---: |
| 1 | Two-page outline, scores on four tests, group agreement | 1.5 |
| 2 | Table of at least six sources, the gap in three sentences | 2.5 |
| 3, 4 | Business canvas, questionnaire, anonymous data from at least 30 people | 3.1 - 3.4 |
| 4, 5 | Break-even spreadsheet and one environmental or community indicator | 3.5, 3.6 |
| 6, 7 | Three scenarios, NPV, critical path, risk table, gate | 5.1 - 5.5 |
| 8, 9 | Table of options, minutes, contributions everyone agreed to | 6.3 |

**What to submit:** a numbered folder with a spreadsheet whose formulas can be opened. The numbers of people and sources are suggestions of the open course; at the university follow your lecturer. Groups without a firm to study may use the Cloud Creek data with a question different from the one in the lessons.

> [!TIP] Submit as you go
> Spend 15 minutes each weekend putting exactly one file in the folder. When the report is due, only joining and revising remain.

> [!WARNING] Ask permission first
> State the purpose, keep it voluntary, record no names and collect only what you need. If you lack data say so; never fill it in yourself.`,ce="Discussion skills (CLO4)",de="Minutes show real debate, a challenger, and decisions with task, person and date.",ue=`> Lesson question: **members' income rose by VND 1.6 million, so did the project create VND 1.6 million?**

After this lesson, you can estimate an effect with a double difference on the 62-household file and state when to trust it *(CLO2, CLO4)*.

## 1. The double difference in four numbers

Cloud Creek ran a 16-week pilot with 24 households. The other 38 kept selling to traders. The file farm_income.csv has monthly income of all 62 before and after.

| VND million a month | Before | After | Change |
| :--- | ---: | ---: | ---: |
| 24 pilot households | 7.8 | 9.4 | 1.6 |
| 38 other households | 7.7 | 8.4 | 0.7 |
| **Double difference** | | | **0.9** |

$$(9.4 - 7.8) - (8.4 - 7.7) = 1.6 - 0.7 = 0.9$$

The other group shows **what happened without the project**: vegetable prices rose in the area and everyone gained 0.7. The part that can be tied to the project is only **VND 0.9 million**, a little over half of 1.6.

> [!EXAMPLE] Example 5: How sure is that result?
> **Data:** standard deviation of the change: 0.61 for the 24 pilot households, 0.57 for the 38 others.
>
> **Sum:** standard error = square root of (0.61² / 24 + 0.57² / 38) = 0.155. Rough 95% range: 0.9 ± 2 × 0.155, or 0.59 to 1.21.
>
> **Conclusion:** the range does not include 0, so chance is an unlikely explanation. "About VND 0.6 to 1.2 million" is more honest than "0.9".

## 2. Check it against the sales book

> [!EXAMPLE] Example 6: Where did that money come from?
> **Data:** 527 boxes sold in the last four weeks, 5 kg each, with growers paid VND 4 thousand a kg more than by traders.
>
> **Sum:** 527 × 5 × 4 = VND 10,540 thousand. Estimated total effect: 24 × 0.9 = VND 21.6 million. The higher price explains only 10.54 / 21.6 = 49%.
>
> **Conclusion:** the other half may come from less waste, or from something the group has not thought of. It is a question to take back to the households, not one to skip.

## 3. Three conditions for trust

1. Before the project the two groups **moved in parallel**. Here there is only one earlier point, so ask for a few more months of data.
2. Nothing big happened to one group only, such as a new road.
3. Members were not chosen because they were already on the rise.

> [!TIP] Ask for data on those who did not join
> Tell them they are the comparison group and will be invited in the next round. Without them you can tell a story but not measure an effect.

> [!WARNING] A common mistake
> Comparing "after" with "after" and concluding. If the groups differed from the start, that gap is an old one.

> Source: the difference-in-differences method is common knowledge in impact evaluation; farm_income.csv is simulated.`,me=`> Lesson question: **when may you write "increases", and when only "goes together with"?**

After this lesson, you can write conclusions exactly as strong as the evidence and state limits without running down your work *(CLO1, CLO4, CLO5)*.

## 1. Five steps

| Step | Evidence | You may write |
| :---: | :--- | :--- |
| 1 | One story | "In one case..." |
| 2 | Many cases, no comparison | "It is often seen that..." |
| 3 | Two things moving together in data | "Is associated with..." |
| 4 | Before and after with a comparison group | "Probably raises, by about..." |
| 5 | Random assignment, or many studies agreeing | "Raises" |

Cloud Creek's VND 0.9 million stands on **step 4**. The provincial study is around step 3 to 4. Most software advertising stands on step 1 and writes as if on step 5.

## 2. Four sentences for each finding

1. **Finding:** the number and its unit.
2. **Evidence:** from where, how many, when.
3. **Limit:** what could make it wrong.
4. **Meaning:** who should do what differently.

> [!EXAMPLE] Example 7: The conclusion of Vy's group
> **Written:** (1) Joining the box scheme probably raises household income by about VND 0.6 to 1.2 million a month. (2) This compares 24 pilot households with 38 others, before and after 16 weeks. (3) There is only one earlier data point and households signed up themselves, so part of the gain may come from more active members. (4) The cooperative should open round two by drawing lots among applicants and start recording data now.
>
> **Conclusion:** stating limits does not weaken this passage. It is stronger because readers see the group knows where it stands.

> [!EXAMPLE] Example 8: Four inflated sentences and their repair
> **Case:** "Proves that" becomes "suggests that". "All farmers" becomes "the 24 pilot households". "Rose sharply" becomes "rose by VND 0.9 million". "Solves completely" becomes "reduces in part".
>
> **Conclusion:** underline every adjective in the results and try to replace it with a number.

## 3. Concluding on the impact of ICT

Putting the four lessons together, a balanced conclusion for your background section could be: *worldwide, ICT adds to growth, but less than hoped and depending on conditions. In Vietnam digital value leans on electronics manufacturing, and the weak spot is how efficiently technology is used. A project that helps small households use existing tools well therefore meets a real gap.*

> [!TIP] Ask for a challenger
> Give one member a single job: try to refute the conclusion for ten minutes. What they find is what the panel will ask.

> [!NOTE] Vietnam perspective
> When the press writes "the digital economy drives growth", place that sentence on the ladder yourself. A rising share shows two things moving together, which is step 3.

> [!WARNING] A common mistake
> Turning the limits into apologies ("time was short, our knowledge is limited"). Limits must say **in which direction** the result could be wrong.

## Exercises and self-check

1. A project raises sales of 10 shops from VND 50 to 62 million; 15 shops outside it go from 48 to 55. Compute the double difference.
2. Download farm_income.csv and recompute the four numbers in the table. How many households outside the pilot saw income fall or stay the same?
3. Write one finding of your group in four sentences and mark its step.

> [!NOTE] Answers
> Question 1: 12 - 7 = VND 5 million. Question 2: 5 households. Question 3 passes when the limit names a direction of error and the meaning says who does what.

> Source: the five steps and four-sentence pattern were written by the editors from general principles of evidence; the VTV24 report is for discussion.`,pe="Computers were everywhere yet hard to see in productivity data.",fe="Double difference",ge="Four sentences for a finding",we="Finding, evidence, limit, meaning.",ye="Which sentence is the fairest summary of the meta-analyses on ICT and growth?",be="ICT always helps poor countries more",ve="The internet is strongest in every study",ke="Polak (2016) finds strong publication bias; Stanley et al. (2018) find a positive average.",Te="Value added subtracts inputs. The sources differ in scope, so read the pattern, not an exact ratio.",xe="More capital per worker",Ae="It was -1.31 percentage points a year. The other three were positive.",Ce="The project group rises from 7.8 to 9.4 and the comparison group from 7.7 to 8.4 (VND million). What is the estimated effect?",tn="1.0",nn="0.9",De="What most weakens a double-difference result?",je="The groups differ in size",Ee="An event hitting only one group is wrongly counted as the project's effect.",Ne="Your data show provinces with more internet users have higher income. Which sentence is worded correctly?",qe="The internet is proven to cause wealth",We="Households signed up themselves, so the effect may be overestimated",Ie="The work has no limits",Pe=`> Lesson question: **from 14% to 30% in five years: how hard is that?**

After this lesson, you can use compound growth to turn a target into a yearly speed and build three scenarios with clear assumptions *(CLO1, CLO5)*.

## 1. A forecast is an "if... then..."

Nobody knows the future. A good forecast only says: *if these things hold, the result will be about this*. So the most important part of a forecast is **the list of assumptions**, not the final number.

Each assumption needs four things: what, value, basis, and what would break it.

## 2. The share rises when digital outgrows GDP

$$s_T = s_0 \\times \\left(\\frac{1+g_{\\text{digital}}}{1+g_{\\text{GDP}}}\\right)^{T}$$

> [!EXAMPLE] Example 1: The speed required
> **Data:** share 14.02% in 2025, target 30% in 2030, so 5 years.
>
> **Sum:** (30 / 14.02) to the power 1/5 = 1.164. If nominal GDP grows 10% a year, digital must grow 1.10 × 1.164 - 1 = 28%.
>
> **Conclusion:** from 2021 to 2025 digital value added grew 12.1% a year on average in current prices, and 18.4% in 2025 alone. The required speed is well above both.

| Scenario | Assumption | Share in 2030 |
| :--- | :--- | ---: |
| Old pace | Rises as in 2020 to 2025, 0.27 points a year | 15.4% |
| 2025 repeated | Each year the share is multiplied by 14.02 / 13.17 = 1.065 | 19.2% |
| Target met | Each year the share is multiplied by 1.164 | 30% |

> [!EXAMPLE] Example 2: What could make the jump happen?
> **Case:** three possibilities: other industries go digital fast, many new electronics plants open, or the definition is widened. The third improves the figure while life stays the same.
>
> **Conclusion:** when a share jumps, check the measure before praising the policy.

> [!TIP] Keep assumptions in their own cells
> In your spreadsheet keep all assumptions in one shaded area. Change a cell and everything follows, and a grader sees at once what you believe.

> [!NOTE] Vietnam perspective
> Calling the 30% target "hard" is not criticism. A target has its own job: to give direction and rally resources. The analyst's job is to show the gap between the present pace and the pace required, and so where things must change.

> [!WARNING] A common mistake
> Taking (30 - 14.02) / 5 = 3.2 and calling it "3.2% growth a year". Those are percentage points; the matching rate is 16.4%.

> Source: statistics office 6/1/2025 and 5/1/2026; Decision 1033/QD-TTg. Nominal GDP growth of 10% is assumed for practice.`,Le="What, value, basis, and what would break it.",Se="Speed needed to reach 30% of GDP",Ve="From 14% to 15% is 1 percentage point, or about 7%.",Oe="Discounted cash flows minus the initial capital.",ze="A colorful chart",Me="A list of assumptions that can be checked",Re="14.02 - 13.17 = 0.85 points. In relative terms it is 6.5%, but that is growth of the share, not of the digital economy.",Be="Because new data are usually wrong",Ge="VND 21 million",Fe="B is unimportant and can be dropped",Xe="The project has too many people",He="60 million is spent, so go on",Qe="The benefit and cost of the money about to be spent",Ue="The team tried very hard",_e="Lower the threshold so it passes",Ye=`> **AI use level: AI-0 (no AI while presenting and answering questions).** While preparing, your group may use AI to check spelling and suggest a structure, but every number and citation must be looked up again by you. The last slide states what AI helped with.

## Requirements

Defend your project in **15 minutes** in week 9, plus 10 minutes of questions *(CLO1, CLO2, CLO3, CLO4)*. The audience plays the decision maker: they must know whether to approve, amend or stop.

1. **Problem (2 minutes):** one real person, one loss, one sourced figure.
2. **Background and gap (3 minutes):** a lesson from another country or firm, and what nobody has answered.
3. **Model and evidence (4 minutes):** who pays, data you collected, how sure the conclusion is.
4. **Proposal (4 minutes):** break-even, the bad case, plan, gate, effects on environment and community.
5. **The decision requested (2 minutes):** one sentence on who should approve what, and the biggest limit.

Every member speaks, and each can answer at least one question on a part they did not do themselves.

> [!TIP] Bring the spreadsheet
> When the panel asks "what if the price falls 10%?", change one cell and show the result. No answer is more convincing.

> [!WARNING] Reading the slides
> The audience reads faster than you speak. If the slides hold every word, they do not need you there.`,$e="Delivery (CLO4)",Je="Interaction and body language (CLO5)",Ke=`> Lesson question: **the table picks C, change the weights and it picks A: whom do you trust?**

After this lesson, you can compare at least three options with a weighted matrix and test whether the conclusion survives new weights *(CLO2, CLO3)*.

## 1. Three truly different options

- **A. Own app:** built to order, full control of data, easy to scale, costly and slow.
- **B. Sell on an e-commerce platform:** quick, customers already there, but customer data stays with the platform and fresh food is hard to ship.
- **C. Simple order form plus a messaging group:** suits growers, keeps the data, but strains when orders grow.

| Criterion | Weight | A | B | C |
| :--- | ---: | ---: | ---: | ---: |
| Cost | 25% | 1 | 4 | 4 |
| Fit with growers | 25% | 2 | 3 | 5 |
| Time to launch | 20% | 1 | 4 | 5 |
| Keeping the data | 15% | 5 | 1 | 4 |
| Room to grow | 15% | 5 | 4 | 2 |
| **Score** | **100%** | **2.45** | **3.30** | **4.15** |

> [!EXAMPLE] Example 5: Reading option C's score
> **Sum:** 0.25 × 4 + 0.25 × 5 + 0.20 × 5 + 0.15 × 4 + 0.15 × 2 = 1.00 + 1.25 + 1.00 + 0.60 + 0.30 = 4.15.
>
> **Conclusion:** C beats B by 0.85, mostly through fit with growers and keeping the data. The report should say **why C wins**, not just give the number.

## 2. Shake the table and see if it falls

> [!EXAMPLE] Example 6: If the cooperative wants to grow very fast
> **Data:** weights changed to 15%, 15%, 10%, 20%, 40%, making growth the top concern.
>
> **Sum:** A = 3.55; B = 3.25; C = 3.45.
>
> **Conclusion:** A wins narrowly. So the real decision is "what does the cooperative want this year?" Recommendation: do C first, keep data exportable, and revisit A when orders near 1,200 boxes a month.

Run at least two other sets of weights. If the winner stays, write "the conclusion is robust". If it changes, write **under which condition**. That sentence helps Director Lanh more than any score.

> [!TIP] Weights before scores
> Ask the people who will use the solution for the weights, date them, then score. Do it the other way round and you will unknowingly tilt the table toward your favorite.

> [!NOTE] Vietnam perspective
> 9 of the 24 pilot households are led by people over 65 and 6 have no smartphone. So growers themselves should score "fit", and option C needs someone to take orders by phone for them.

> [!WARNING] A common mistake
> Setting up two hopeless options so that yours wins. The panel spots it at once with: "Who would really choose A?"

> Source: weighted decision matrices and sensitivity analysis are common knowledge; scores and weights are the fictional group's assumptions.`,Ze=`> Lesson question: **if Director Lanh reads only one page, what must be on it?**

After this lesson, you can write a report in six parts, cite correctly and revise in three passes *(CLO3, CLO4)*.

## 1. Six parts of the report

| Part | Answers the question | From lessons | Suggested share |
| :--- | :--- | :---: | ---: |
| 1. Problem | Why is it worth doing? | 1.5, 6.1 | 10% |
| 2. Background and lessons | What have others done, what is missing? | Chapters 1, 2, 4 | 20% |
| 3. Model and survey | Who pays and why? | 3.1 - 3.4 | 25% |
| 4. Feasibility and forecast | Can it survive? | 3.5, 5.1 - 5.3 | 20% |
| 5. Proposal and plan | Who does what, when, and when to stop? | 5.4, 5.5, 6.2, 6.3 | 20% |
| 6. Conclusion | How is the question in part 1 answered? | 4.4 | 5% |

The summary page comes first but is **written last**. It has five sentences: problem, method, main results with figures, proposal, and the conditions under which the proposal holds.

> [!EXAMPLE] Example 7: The summary by Vy's group
> **Written:** Cloud Creek throws away 18% of its vegetables because demand is unknown in advance. We surveyed 240 people and followed 16 weeks of trial sales with 24 households. The last four weeks sold 527 boxes, above the break-even of 500; members' income rose by about VND 0.6 to 1.2 million a month. We propose expanding with a simple order form and the remaining VND 120 million. This holds only if orders stay above 500 a month after Tet.
>
> **Conclusion:** after reading it, one can decide or know what to ask next.

## 2. Citing, and stating AI help

In APA 7 the text carries (author, year) and the list at the end holds enough for others to find it. For example:

- In the text: (Stanley et al., 2018).
- In the list: Author. (Year). *Title*. Journal, volume(issue), pages. DOI link.

**List only sources you opened and read.** AI tools can produce references that sound real but do not exist, so reopen every entry from its original link. The AI statement gives three things: the tool, the task, and what you checked.

## 3. Revise in three passes, one job each

1. **Ideas:** read only headings and first sentences. Do they tell a story?
2. **Numbers:** one reads figures from the report, another checks the spreadsheet.
3. **Sentences:** cut spare words, read hard passages aloud.

> [!EXAMPLE] Example 8: One number in three places
> **Case:** the summary says 527 boxes, part 4 says 517 and a slide says "over 550". Duc finds this through a **number log**: one row per key figure, with its source and the pages that use it.
>
> **Conclusion:** one wrong figure makes readers doubt a hundred right ones.

> [!TIP] Headings that state findings
> Replace "Survey results" with "Of ten who like it, fewer than two pay ahead". Skimmers still get it. The figure is 24 / 145 = 17%.

> [!NOTE] Vietnam perspective
> University reports often need a cover, contents, list of tables and appendices in the department's template. Ask for it in week 1. Put the questionnaire, anonymized data and spreadsheet in the appendix.

> [!WARNING] A common mistake
> Each writes a part and the group glues them together on the last night. Different voices are a small flaw; different assumptions between parts are a big one.

> Source: APA 7 rules are given from common knowledge; the six parts and three passes were written by the editors.`,et=`> Lesson question: **the panel asks what you do not know: stay silent, guess, or what?**

After this lesson, you can present the project in 15 minutes and answer with evidence, even when you do not know *(CLO4, CLO5)*.

## 1. Where do fifteen minutes go?

| Minutes | Part | Slides |
| :---: | :--- | ---: |
| 0 - 2 | One person, one problem, one number | 1 |
| 2 - 5 | Background and gap | 2 |
| 5 - 9 | Model, survey, pilot results | 4 |
| 9 - 13 | Feasibility, proposal, plan, gate | 3 |
| 13 - 15 | Limits and the decision requested | 1 |

> [!EXAMPLE] Example 9: How many words fit?
> **Sum:** clear speech runs at about 130 words a minute. 15 minutes less 2 for changing speakers and slides leaves 13 × 130 = 1,690 words, or about 420 each for 4 people.
>
> **Conclusion:** the report is several times longer. A talk means choosing, not reading faster.

## 2. One idea a slide, with evidence

The title is a statement; the rest is one chart or small table that proves it. Text is large enough for the back row. The source sits under the picture.

## 3. Answering hard questions

Four steps: **hear it out**, **restate briefly**, **answer first and explain after**, **point to evidence**. When you do not know: say so, say the closest thing you do know, and say how you would find out.

> [!EXAMPLE] Example 10: Three questions Vy's group faced
> **Asked:** "What if a big platform sells vegetable boxes too?" **Answer:** "We would lose some customers. Our strengths are same-morning picking and growers known by name. If orders stay below 500 for two months, the stopping gate applies."
>
> **Asked:** "Is the 0.9 million certain?" **Answer:** "It lies between about 0.6 and 1.2. Households signed up themselves, so it may be too high. For round two we suggest drawing lots."
>
> **Asked:** "How does direct selling change the cooperative's tax?" **Answer:** "We have not studied that. The first step in our plan is to ask the cooperative's accountant and the tax office."

> [!TIP] A mock panel
> Ask another group to be the panel with three hard questions each. Rehearse at full length at least twice, once without a projector.

> [!NOTE] Vietnam perspective
> Young Vietnamese are often shy of saying "I do not know" before teachers. In a defense, that sentence plus a way to find out is worth more than a confident guess.

> [!WARNING] A common mistake
> Letting the strongest member answer everything. The syllabus also grades teamwork, so agree in advance who takes which area.

## Exercises and self-check

1. Write a five-sentence problem statement for your topic. Underline the figure in sentence 4.
2. Two options and three criteria weighted 50%, 30%, 20%. X scores 4, 2, 5; Y scores 3, 5, 3. Which wins? And with weights of 70%, 10%, 20%?
3. List the five questions you fear most at the defense and write answers that begin with the conclusion.

> [!NOTE] Answers
> Question 2: with the first weights X = 3.6 and Y = 3.6, a tie, so the table cannot decide. With the second, X = 4.0 and Y = 3.2, and X wins. Question 1 passes when an outsider understands who loses what. Question 3 passes when at least one answer is "not known yet" with a way to find out.

> Source: speaking rate and answering steps are common presentation practice; grading criteria follow syllabus 079780.`,tt="Weighted matrix",nt="Multiply scores by weights and add up to compare options.",ot="Change the assumptions and see whether the conclusion changes.",st="AI statement",at="The tool, the task, what was checked.",it="The cooperative needs AI",rt="Which proposal is the most complete?",ht="It has an actor, a period and an indicator. Nobody could check whether the other three are done.",lt="X wins, 3.8 to 3.2",ct="State under which conditions each option wins",dt="The decision maker needs to know which priorities the conclusion rests on.",ut="Ask the AI again whether it is real",mt="Change the year to look recent",pt="It may not exist or may say something else. Asking the same tool again is no check.",ft="We do not know yet; the first step in our plan is to ask the accountant and tax office",gt="That part is not important",wt="The full text of a section",yt=`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, check spreadsheet formulas and spelling. The analysis, figures, arguments and wording must be your own. Never put anyone's personal data into an AI tool. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

The group project report, 5,000 to 7,000 words without appendices, due in week 9 *(CLO1 to CLO5)*. Choose **one** of three directions:

1. **A digital business strategy for a real firm or cooperative** that agrees to be studied.
2. **A small digital venture:** your own idea with at least one test on real customers within four weeks.
3. **Policy for a province or an industry:** assess impact, forecast and propose for one bottleneck, for example Cloud Creek with a new question.

## Six parts

1. **Problem** in five sentences with the size of the loss (Lesson 6.1).
2. **Background, experience and gap:** at least eight sources you have read (Chapters 1, 2, 4).
3. **Model and evidence:** business canvas or research model, data and how it was collected (Chapter 3).
4. **Feasibility and forecast:** break-even, three scenarios, assumptions stated (Lessons 3.5, 5.1 to 5.3).
5. **Proposal and plan:** at least three options compared, plan, risks, gate, effects on environment and community (Chapters 5, 6).
6. **Conclusion:** answer the question of part 1, state limits and the likely direction of error (Lesson 4.4).

Add a one-page summary at the front. Appendices hold the questionnaire, anonymized data, spreadsheet, AI statement and contributions. Word and source counts are suggestions of the open course; at the university follow your lecturer.

> [!TIP] Write from the middle outward
> Start with parts 3 and 4, where the data are. Write part 1 later and the summary last.

> [!WARNING] Invented data
> A survey of 12 real people is worth more than 300 invented rows. Making up data is academic fraud, and opening the spreadsheet is enough to see it.`,bt="The gross value of trades on a platform",vt="Check whether both use the same definition and scope",kt="Cost falls when you produce more",Tt="Price 200, variable cost 140, fixed costs 24,000 (VND thousand a month). What is break-even?",xt="Because their answer costs them something",At="Praise is free. Money, time or a signature shows intent more clearly.",Ct="People used the internet less",Dt="Revenue was given in the wrong unit",jt="More assembly lifts revenue while the domestic part stays thin.",Et="The length of the report",Nt="The color of the logo",qt='Written after the results, any figure becomes a "pass".',Wt="NPV is VND 16 million, so go ahead",It="NPV is negative since capital exceeds one year's income",Pt="NPV is about VND 7.3 million, positive",Lt="When society gains more than the cost but the firm alone does not gain enough",St="When the firm already earns a lot from it",Vt="If the firm would do it anyway, support adds nothing.",Ot="What is the critical path of a project?",zt="The tasks done by the leader",Mt="To finish earlier you must shorten a task on this chain.",Rt="The project is 1 week late",Bt="The project still ends in 8 weeks",Gt="Which source may appear in your reference list?",Ft="One AI suggested that you could not open",Xt="One added to lengthen the list",Ht="Midway, vegetable prices jump and many growers want to sell elsewhere. What should your group do first?",Qt="Delete the data of that month",Ut="The model was built to be updated. Real shocks are good data for the risk section.",_t="To skip rehearsing the talk",Yt="The challenger's questions are often the panel's questions.",$t="After the course you want to try selling a small idea. Which first step teaches the most for the least money?",Jt="Wait until all data are in",Kt="The world's largest electronics industry",Zt="Technical",en="VNEconomics Editorial Board",on={"197fgt9mbwh":`## 1. What will this course help you do?

By the end your group has a **complete project**: a question worth asking, data you collected, feasibility sums, a forecast, a proposal and a 15-minute defense. Each chapter teaches something about the digital economy and hands you one piece of the project, so with steady weekly work only joining and revising remain in week 9.

The course follows the syllabus **Digital Economics Project (079780)**, 2 credits, **100 hours**: 15 hours of theory, 30 of practice and 55 of self-study over 9 weeks. The syllabus asks for no earlier course, but it is easier if you have taken a digital economics course and can use a spreadsheet.

**Books in the syllabus:**

- Nguyen Van Thao, Nguyen Manh Hung (eds., 2024), *Developing the Digital Economy in Vietnam* (in Vietnamese), National Political Publishing House (main textbook).
- Jelassi and Martinez-Lopez (2020), *Strategies for e-Business*, Springer.
- Wirtz (2019), *Digital Business Models*, Springer.
- Aagaard (2019), *Digital Business Models*, Palgrave Macmillan.
- Graham (2019), *Digital Economies at Global Margins*, MIT Press.

The lessons, examples and questions here were **written by our editors** from common knowledge and public sources named in each lesson, and do not copy the books. Where they differ, follow your textbook and lecturer.

**Added to the syllabus:** its chapters follow broad topics of the economy, while its outcomes ask for firm strategy, teamwork, environment and community. So the course adds choosing a topic, mapping an ecosystem, judging sources, surveys, break-even, environmental indicators, the double difference, NPV, the critical path, stopping gates, the decision matrix, report writing, stating AI use and the defense, plus a dataset for practice. Laws and figures were checked up to 28 December 2026 and keep changing, so look them up again before use.

## 2. How should you study each lesson?

1. **Answer the lesson question** in one minute, before you look at anything else.
2. **Watch the video** and note one new thing and one thing to check. The videos come from outside channels, some of them in English.
3. **Read the lesson and redo the sums** in a spreadsheet with Cloud Creek's figures, then put in your own.
4. **Add a piece to the project file** following the schedule in Assignment 1.
5. **Use the flashcards and take the quiz.** Below 70%, read the explanations and try again.

**9 weeks:** week 1 Chapter 1; week 2 Chapter 2; weeks 3 and 4 Chapter 3; week 5 Chapter 4; weeks 6 and 7 Chapter 5; week 8 Chapter 6; week 9 is for the defense, the report and the final practice test.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Group work | 30% | Assignment 1: project file |
| Group presentation | 20% | Assignment 2: project defense |
| Final essay | 50% | Assignment 3: project report |

Your total **on this platform** has three parts: assignments 60%, quizzes 20% and lesson completion 20%. If you take this course at the university, your lecturer decides the official grade. Under the syllabus, missing **more than 20%** of the classes bars you from the final assessment, and the pass mark is 4.0 out of 10. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four rules for project work

- **Problem first, technology second.** If a sheet of paper solves it, start with paper.
- **Never invent a number.** If data are missing, say so and say how you will find them.
- **Write assumptions down.** Others must be able to change one and rerun the sums.
- **Ask who may lose.** Older growers, small traders, the river: all belong in the project.`,xva9rsmf4e:e,g3sdsxwpl2:t,"1m1clm0yygp":`> Lesson question: **does a vegetable seller who takes orders by text message belong to the digital economy?**

After this lesson, you can retell the four stages of the digital economy and place an activity in the right circle: core, digitalized or outside *(CLO1)*.

## 1. Four stages

| Stage | What became cheap | How business changed |
| :--- | :--- | :--- |
| Computers | Calculation | Books, payroll and stock are automated |
| The internet | Sending information far away | Websites, email, online sales |
| Phones and platforms | Finding and matching buyers and sellers | Ride hailing, food delivery, e-wallets |
| Data and AI | Prediction | Recommendations, demand forecasts, assistants |

Each stage made **one costly thing almost free**. When one thing gets cheap, what goes with it gets precious. Finding customers is now cheap, so trust and on-time delivery become the hard part. "What just got cheap, and what became precious because of it?" is the quickest way to spot a project opportunity.

## 2. The legal definition and three circles

The Law on Digital Transformation, No. 148/2025/QH15, in force from 1/7/2026, says in Article 3 that the digital economy is economic activity based on digital data, infrastructure, systems, platforms and operating models. That is broad. For a project you need a finer ruler:

1. **Core circle:** making the technology, such as electronics, telecoms, software and data services.
2. **Digitalized circle:** other industries using technology to add value, such as banking, retail and farming.
3. **Outside:** activity that uses no technology, or uses it without changing the value created.

> [!EXAMPLE] Example 1: Three vegetable sellers
> **Data:** seller A gets 10 messages a day and still writes in a notebook. Seller B uses order history to decide how much to buy and cuts spoilage from 18% to 8%. Company C writes farm software.
>
> **Sum:** on 1,000 kg of vegetables, B saves 180 - 80 = 100 kg. That is new value created by data.
>
> **Conclusion:** C is core, B is digitalized, and A has only swapped a landline for a smartphone.

> [!TIP] The "pull the plug" test
> Imagine switching off all technology for a week. If the firm is merely inconvenienced, it has only computerized. If the way it earns money collapses, it is truly in the digital economy.

> [!NOTE] Vietnam perspective
> The Ministry of Science and Technology reports about 82,723 digital technology firms operating as of September 2026. That is the core circle. Most openings for your project lie in the digitalized circle: hundreds of thousands of small firms with real problems to solve.

> [!WARNING] A common mistake
> Treating "has a social media page" as being in the digital economy. Ask further: which decision has the data from that page changed?

> Source: Law on Digital Transformation 148/2025/QH15, Articles 3 and 47; Ministry of Science and Technology, September 2026. The three sellers are fictional.`,"1i87zp0pgeh":`> Lesson question: **one paper says 14%, another says USD 49 billion, so how big is Vietnam's digital economy?**

After this lesson, you can tell apart three measures of the digital economy and recompute its share of GDP *(CLO1)*.

## 1. Three rulers, three answers

| Measure | What it counts | Comparable with GDP? |
| :--- | :--- | :--- |
| Value added | New value created, after inputs bought from others | Yes, GDP is the sum of value added |
| Revenue | All sales, including bought-in parts | No, it double counts |
| Gross merchandise value (GMV) | Value of goods passing through platforms | No, most of it is made by other industries |

## 2. The official figure

The statistics office puts digital value added in 2025 at **14.02% of GDP**, about USD 72.1 billion. It was 12.66% in 2020 and 13.17% in 2024. The method adds two parts:

$$\\text{Share} = \\frac{\\text{core} + \\text{digitalized}}{\\text{GDP}} = 8.42\\% + 5.6\\% = 14.02\\%$$

The core comes from seven technology industries. The digitalized part is harder: the office estimates how much of other industries' inputs are digital products and infers the matching value. The figure is therefore **an estimate with a method**, not a count of every invoice.

> [!EXAMPLE] Example 2: Checking the sum
> **Data:** core USD 43.3 billion, digitalized USD 28.8 billion, total share 14.02%.
>
> **Sum:** 43.3 + 28.8 = 72.1. Implied GDP is 72.1 / 0.1402, about USD 514 billion. The core makes up 43.3 / 72.1 = 60%.
>
> **Conclusion:** three figures from one source agree. Run this check on every figure before it enters your project.

> [!EXAMPLE] Example 3: Why "USD 49 billion" is no contradiction
> **Data:** the e-Conomy SEA 2026 report projects Vietnam's GMV at USD 49 billion: e-commerce 32, online media 7, transport and food 6, online travel 5.
>
> **Sum:** 32 + 7 + 6 + 5 = 50, which is 1 off the published total, possibly from rounding.
>
> **Conclusion:** GMV looks at a few online consumer sectors and counts the full price of goods. It leaves out electronics factories. The two figures answer two questions.

> [!TIP] Write a number with three things
> What it measures, which year, who published it. Without all three nobody can check it, and a grader may ignore it.

> [!WARNING] A common mistake
> Dividing GMV or revenue by GDP and calling it "the digital share". Top and bottom of the fraction must be of the same kind.

> Source: National Statistics Office, releases of 6/1/2025 and 5/1/2026; e-Conomy SEA 2026 as reported by the Government portal on 5/11/2026.`,qqg0sta3wi:n,"12bngaodqlp":`> Lesson question: **the vegetables are good and buyers exist, so where does the money leak?**

After this lesson, you can draw the digital ecosystem of a firm and mark where information gets stuck *(CLO2)*.

## 1. Meet the Cloud Creek cooperative and four students

Cloud Creek is a fictional cooperative of **62 vegetable-growing households**, run by director Lanh. It harvests about 40 tonnes a month, sells nearly all of it to traders at VND 11 thousand a kg, and throws away 18% that is unsold or bruised. Four students, Vy, Duc, An and My, choose it for their project. The course follows them from choosing a topic to the final defense.

## 2. The map: who gives what to whom

| Party | Gives | Receives | Information stuck |
| :--- | :--- | :--- | :--- |
| Growers | Vegetables, labor | Money, 10 days late | Do not know next week's demand |
| Cooperative | Collection, transport | A fee per kg | Paper books, unclear who delivered in full |
| Traders | Quick cash | Price margin | Do not share resale prices |
| Eaters | Money, opinions | Vegetables of unknown origin | Feedback never reaches growers |

Look at the last column: **all four blockages are blockages of information**, not a missing app. That is why the map comes before the technology.

> [!EXAMPLE] Example 5: What is the waste worth?
> **Data:** 40 tonnes a month, 18% thrown away, trader price VND 11 thousand a kg.
>
> **Sum:** 40,000 × 18% = 7,200 kg; 7,200 × 11 = VND 79,200 thousand, or VND 79.2 million a month.
>
> **Conclusion:** split over 62 households, each loses nearly VND 1.3 million a month. The group now has a problem measured in money.

> [!TIP] Follow one bunch of greens
> Pick one real item and follow it from start to user for a day, noting the time at each stage. You will see what nobody mentions in interviews.

> [!NOTE] Vietnam perspective
> Article 38 of the Law on Digital Transformation bars owners of intermediary platforms from unlawfully blocking or discriminating against other providers. When a big platform sits in the middle of your map, ask: can the cooperative take its customer data elsewhere?

> [!WARNING] A common mistake
> Drawing a map made only of software names. An ecosystem is first of all people and what they want; software is just the wiring.

> Source: the Cloud Creek cooperative and all its figures are fictional, for practice; Law 148/2025/QH15, Article 38.`,"16vgxse5rjq":`> Lesson question: **"Digital transformation in Vietnamese agriculture" sounds fine, so why is it sent back?**

After this lesson, you can score an idea with the four tests of the syllabus and write a two-page outline *(CLO2, CLO4, CLO5)*.

## 1. From theme to question

A theme is a territory; a topic is **a question you can answer in nine weeks**. A short formula: *how can [who] reach [a measurable result] within [time], through [a digital way of working], given [a constraint]?*

> [!EXAMPLE] Example 6: Three rewrites by Vy's group
> **Version 1:** digital transformation in Vietnamese agriculture. Too wide, impossible to check.
>
> **Version 2:** build a vegetable-selling app for a cooperative. The answer came before the question.
>
> **Version 3:** how can Cloud Creek sell 800 vegetable boxes a month directly to eaters by its second year, at a profit and with less waste, with no more than VND 180 million of capital?
>
> **Conclusion:** the last version has a who, a number, a deadline and a cost cap, so at the end you can say whether it was met.

## 2. The four tests in the syllabus

| Test | Question | Weight | Cloud Creek | A new e-wallet |
| :--- | :--- | :---: | :---: | :---: |
| Industry knowledge | Can you meet insiders? | 30% | 4 | 2 |
| Experience | Has a member done something close? | 20% | 3 | 2 |
| Skills | Can four people do it in nine weeks? | 30% | 4 | 1 |
| Originality | How does it differ from what exists? | 20% | 3 | 2 |
| **Score** | | **100%** | **3.6** | **1.7** |

The syllabus asks each group to pick a hypothetical project from a firm applying digitalization and to cover these four points. Read the lowest score too: one test below 2 is usually reason enough to change topic, however good the total.

## 3. A two-page outline

1. The one-line question and why it matters, with one figure.
2. The ecosystem map and the blockage.
3. Three things known, three unknown.
4. How you will find out: which data, whom to ask, what to compute.
5. Who does what in which week, and what would make you drop or change the topic.

> [!TIP] Write the exit reason in advance
> "If we have not interviewed 5 people by week 3, we change topic." One such line saves many groups from panic in week 8.

> [!WARNING] A common mistake
> Choosing a topic because a technology is hot. Technology is an answer; a topic starts from someone with a difficulty.

## Exercises and self-check

1. Choose a firm you can reach by bus. Draw the four-column table of Lesson 1.4 and circle the biggest blockage.
2. A household sells 600 kg at VND 11 thousand a kg after throwing away 18% of its harvest. How many kg did it harvest?
3. Score two of your group's ideas with the four tests, then write the one-line question for the winner.

> [!NOTE] Answers
> Question 2: 600 / 0.82, about 732 kg. Question 1 passes when the blockage is information or cash flow, not "no app". Question 3 passes when the question has a number and a deadline.

> Source: the four tests come from syllabus 079780; weights and scores are illustrative.`,okiisgs1uq:o,nlar72wgt2:s,"18si9q6qq2d":"Digitalized circle","2bxlingfdri":"Other industries using technology to add value.",rj3n5g69qm:a,"1m57w8esjzg":"New value created after subtracting inputs bought from others.",q4amj3926d:i,"191489qyn12":"14.02% of GDP: core 8.42% and digitalized 5.6%.",vm2jhzeby3:r,"1cmv6y42ioy":"Three gaps in technology markets",tr4e7pfee3:h,"2efdcw1wkex":"Four topic tests",cujkze59e3:l,rv74jgirmd:c,"1rd66ypxoqb":"Has a who, a measurable result, a deadline, a method and a constraint.","1pm1lvnj3cm":"Which activity belongs to the core of the digital economy?",sllpoi1c33:d,"24xiv656hxd":"A farmer selling vegetables online","23i9vw7y1rc":"A firm that writes warehouse software",np0wg56l01:u,"1deoqpsp0yj":"The core makes the technology. The other three use it in other industries, which is the digitalized circle.","27c44sxxado":"Which measure of the digital economy can be compared with GDP?","2fijwdvebn5":"Gross merchandise value","1lgxqs1loee":"Export revenue","14tsimofl6b":"Number of internet users",iew73gy4vy:m,"546lla31lg":"In 2025 the digital economy was about USD 72.1 billion, with a core of USD 43.3 billion. What share is the core?","10pkvdn0wsm":"About 40%",ko7gsqgdsf:p,"1qp9wg2vi1r":"About 14%","1eqp7qpcvx7":"About 75%","2dtiwjg548b":"43.3 / 72.1 = 60%. The 14.02% is the share of the whole digital economy in GDP.",ukjzalz256:f,"17nldvupjab":"A platform too strong","14zjdj7h74q":"Too much shared infrastructure","10neiirt4bn":"Technology prices falling too fast","1kkofhoeueh":"Benefits spilling over to others","18j6799f8r4":"Whoever pays does not get all the benefit, so less is done than society would want.","8mg0jivyy8":"A course costs VND 20 million, returns 15 million to the firm and 12 million to others. Which support is enough without waste?","1x5hojxvl6y":"VND 2 million","2ee74e12e74":"VND 12 million",y2fsqi1iig:g,i1s14uw6m:w,pa5gulc23k:y,"1ag8rn40bcu":"What stands out most in the Cloud Creek ecosystem map?","2bx2ccpe4cn":"The cooperative lacks its own app","7cq4s31jbd":"Eaters dislike vegetables",cyzqg23pp8:b,"1pe6tx6za2b":"Traders pay the slowest","2821msv7g8h":"Growers do not know demand, eaters do not know origin. Technology helps only when it joins the right gap.",l9dvjbcb6f:v,x88vh7u4x:k,"1er2yof64ux":"Digital transformation of Vietnamese retail","1g0pkrphuwf":"An AI app for cafes","14n47qlb1j2":"The digital economy and the future","21b0f7ezchn":"It has a who, a number, a deadline and a method. The other three can never be judged as met or not.",ekq0yeneb8:T,"1re837gz3x9":"Keep it, the total is high","2blezc1d9od":"Narrow or change it, since one very low score can sink the project","253nb8encd4":"Change the weights to raise the total",kdftozwiik:x,nwpcmw8uhu:A,lbfditnqxm:C,"1qeqmbayrid":`> Lesson question: **how did a country of just over 1 million do what many big countries have not?**

After this lesson, you can draw out the order in which a small country built its digital base and compute the gap between access and use *(CLO1, CLO2)*.

## 1. Building from the bottom up

| Layer | Question it answers | What it makes possible |
| :--- | :--- | :--- |
| Identity | Who are you? | One login for all services |
| Signature | Do you agree? | Contracts without meeting |
| Data exchange | Does another office already know this? | No papers handed in twice |
| Services | What do you need? | Taxes, company registration, health care |

Estonia's official fact page says 99% of residents have an ID card, 100% of state services are online and 64% of Estonians use the card regularly. Singapore has similar layers and a small, rich market: its digital economy reached SGD 128.1 billion in 2024.

> [!EXAMPLE] Example 2: Having a card is not using it
> **Data:** 99% have the card, 64% use it regularly.
>
> **Sum:** 64 / 99 = 65% of card holders use it regularly. Of every 100 holders, 35 mostly leave it in a drawer.
>
> **Conclusion:** even in the model country, use trails access. Your project must set targets for **real users**, not accounts opened.

## 2. What is special to them?

Before copying, underline the conditions. Estonia is small and rebuilt its state almost from scratch in the 1990s, so it had few old systems to replace. Singapore has high income and one level of government. Those cannot be carried over. What can be carried over is **the order**: identity first, data exchange next, good-looking services last.

> [!EXAMPLE] Example 3: The same order at cooperative scale
> **Case:** Vy's group plans a beautiful ordering page. Duc asks: "Does each household have a code yet? If one delivers short, who knows?"
>
> **Conclusion:** the group reorders the work: household codes and delivery slips first, one shared data table next, the ordering page last. Early costs fall and errors surface sooner.

> [!TIP] Look for "what came before"
> When you read about a success, look for what the country did five years before the praise. That is the part worth learning.

> [!NOTE] Vietnam perspective
> Vietnam aims for all citizens aged 14 and over to have an ID and an electronic identity account by 2030, so it is building the first layer at many times Estonia's scale.

> [!WARNING] A common mistake
> Writing "Vietnam should learn from Estonia" without saying what to take and what to leave.

> Source: e-Estonia Facts page, updated November 2026; IMDA 6/10/2025; Decision 1033/QD-TTg. Population and the 1990s setting are common knowledge.`,na8erjd6y4:D,"1jx5xu8yglw":`> Lesson question: **why does a faithful copy of a good model still fail?**

After this lesson, you can filter a foreign experience with four questions and write it as a usable lesson *(CLO1, CLO3)*.

## 1. The four-column test

| Question | Online-selling villages in China | The Cloud Creek area |
| :--- | :--- | :--- |
| What did they do? | A few households opened shops, neighbors copied | Two households have sold on social media |
| Which conditions helped? | Dry goods that travel; cheap delivery | Fresh greens, only within 60 km |
| What do we lack? | | Cold storage, a shared harvest plan |
| What small test? | | 24 households, one district, 16 weeks |

Many developing countries share a few lessons: **shared infrastructure before apps; skills along with devices; start from what people already do daily; and measure real use**. This is a frame for reading, not a recipe.

> [!EXAMPLE] Example 6: Writing a lesson that is a lesson
> **Weak:** Vietnam should promote rural e-commerce as China did.
>
> **Strong:** villages that did well often began with one easily shipped product and a few model households. Fresh greens do not ship easily, so Cloud Creek takes only the "model households" part and tries it with 24 households for 16 weeks.
>
> **Conclusion:** the strong version says what to take, what to leave, why, and how to test it.

## 2. Who is left behind?

Of the 62 households, 9 are run by people over 65 and 6 have no smartphone. If the project works only through an app, it helps the stronger and weakens the weaker. The syllabus wants strategies that always care for the community, so each imported lesson needs one more line: *how will those without technology take part?*

> [!TIP] Find another storyteller
> For each success story, find one source not written by that country or company.

> [!NOTE] Vietnam perspective
> Under Article 37 of the Law on Digital Transformation, small firms, cooperatives and household businesses in disadvantaged areas have priority for support. A project with a "nobody left behind" part is therefore both fair and easier to fund.

> [!WARNING] A common mistake
> Telling only of the winners. Ask how many villages tried and gave up with nobody filming them.

> Source: a VTV24 report used as a case; Law 148/2025/QH15, Article 37. Household figures are fictional.`,hkhw39hkur:j,mghaptd3z4:E,"26r2zjszmrl":"Check definition, denominator, year and publisher.","17tblp7k0bn":"China: 10.5% and 35%",h0683139ep:N,"11yq7w1bep4":"Estonia's order","25nxsnumue6":"Identity, signature, data exchange, and only then services.",nayvwtbe6u:q,"1erj3i2y4ks":"99% have the card, 64% use it regularly: measure real use.",otjdskaoqu:W,"198lndqsvc2":"Shared rails for identity, payments and data.",bpi4upky39:I,q9chzg8ekq:P,"1hx7a700lux":"Reading sideways","2eygvu9h9jq":"Leave the page and see what others say about the source.","1sueoh35es1":"The gap in three sentences",u97olebg7z:L,"18jf1gfdefa":"Why can China report both 10.5% and 35%?",dqxwvipnsq:S,"1bw50osreg0":"They belong to two different countries","11yczw4jwf6":"One counts core industries only, the other counts more broadly","56e5x6i62g":"GDP fell sharply between them","1igm44slumc":"The definition decides the number. Always state narrow or broad.",im4wad63lz:V,gptisxe8mo:O,"1hx4i952ie8":"14.02%","1m6n7ei9s1":"5.6%",dzweliq9hw:z,"1cnrhfo5d6y":"8.42% is the core. 14.02% includes the digitalized part and 46.30% is Bac Ninh alone.","19ydt24iaip":"Which layer comes first in building digital services, by Estonia's experience?",h2ep6dw8s9:M,"1tdok9u5pvj":"Identity",qjg4mniunv:R,"5l1j9sib2u":"A virtual assistant","20qn5ecrupk":"Without knowing who is who, nobody can sign, exchange data or serve the right person.","2bzyi24ybxa":"Your app has 800 accounts and 280 people used it this month. Which figure should you report as the result?","2bautnpuvqw":"800 accounts, as it is larger","222u7fzmp0v":"1,080, the sum of both",vhg4jmw2ji:B,"2cr5f3fow8z":"280 real users, or 35% of accounts","108qq9sprtl":"280 / 800 = 35%. Use creates value; an account is only a chance.",havzg75h8r:G,"222zb1z5hzu":"Only private platforms use phones",pehsemwl3n:F,"258h0vqnfne":"Private platforms carry no risk","1nm9bucd3ml":"Who builds, who sets fees and who holds the data","1nsh0s4qxx4":"Both are useful and both carry risks. The difference is who decides.",jn2tuxx6ip:X,"1javr63kaxu":"Ask for a province-wide budget at once",iyfpdv0vx2:H,"12fyqtsu0zf":"Find the missing conditions, then try it with a few dozen households","293e4wj22ef":"Drop it, countries differ",ec27ya558r:Q,"26rfmq8xfaj":"Nine articles quote the same release. How many independent sources do you have?","2bhf26d58zh":"They repeat one measurement. Cite the original and look for another measurement if there is one.","18nltixjvt9":"Which is a well-written gap?","3dba07xtiz":"Nobody has studied agriculture","2gebiqq6sxc":"ICT is linked to provincial productivity, but whether small farms earn more by selling directly is unknown, so the cooperative hesitates to invest",vvox7i6ax6:U,"2f6dws0145t":"Our group likes technology","22bvwpeo90i":"It states what is known, what is unknown and the decision being held up.","2gbcmrpbhjc":`> Lesson question: **is "selling vegetables online" a business model yet?**

After this lesson, you can fill in the nine blocks for your project and point out the riskiest assumption *(CLO2, CLO3)*.

## 1. What is a model, and what is it for?

A model is a simplified drawing of reality that keeps the parts deciding the result. Your project uses two kinds: a **business model** answers "how is money made", and a **research model** answers "what changes what". This lesson covers the first.

## 2. Nine blocks for the Cloud Creek box

| Block | The group writes |
| :--- | :--- |
| Customers | Busy families and offices in one district |
| Value offered | 5 kg of traceable vegetables a week, no market trip |
| Channels | Order page, messages, word of mouth in offices |
| Relationships | Monthly plan that can be paused at any time |
| Revenue | VND 189 thousand a box |
| Resources | 62 households, a small truck, consenting customers |
| Activities | Harvest planning, packing, delivery |
| Partners | Building managers, a testing laboratory |
| Costs | VND 125 thousand a box and VND 32 million a month |

Every block is **an assumption**, not a fact. Read it this way: "We *believe* busy families will pay VND 189 thousand, and we will know we are wrong if fewer than 30% of those asked accept that price."

> [!EXAMPLE] Example 1: Finding the riskiest assumption
> **Data:** the group gives each assumption two scores from 1 to 5: damage if wrong, and how unsure. Customers pay VND 189 thousand: 5 and 4. Households deliver in full: 4 and 3. The order page works: 3 and 1.
>
> **Sum:** 5 × 4 = 20; 4 × 3 = 12; 3 × 1 = 3.
>
> **Conclusion:** test the price first. Many groups do the reverse and spend six weeks on the website, the surest part.

> [!EXAMPLE] Example 2: Change one block and the drawing changes
> **Case:** An suggests switching from families to restaurants. They buy 30 kg at a time but want low prices and pay 30 days late.
>
> **Conclusion:** price, delivery, cash flow and even the "traceable" promise must be rewritten. The nine blocks are linked, so never edit one alone.

> [!TIP] Start with the two blocks on the right
> Write customers and value first. If those two are vague, the other seven are decoration.

> [!NOTE] Vietnam perspective
> In small Vietnamese firms the "relationships" block often lives in the owner's own phone. When the owner is busy, sales stop. Turning it into a shared list, with customers' consent, is already a real digital step.

> [!WARNING] A common mistake
> Filling nine blocks with general words such as "high quality" and "fair price". If a rival could copy the sentence, it says nothing.

> Source: the nine-block Business Model Canvas by Alexander Osterwalder and Strategyzer, retold from common knowledge; all figures belong to the fictional cooperative.`,"1ra2ccfkuz4":`> Lesson question: **no sellers means no buyers and no buyers means no sellers, so whom do you start with?**

After this lesson, you can choose the digital model that suits your project and check whether network effects are real *(CLO1, CLO2)*.

## 1. Four common models

| Model | Where money comes from | Hard part | Everyday example |
| :--- | :--- | :--- | :--- |
| Direct sales | Price minus cost | Delivery, stock | The Cloud Creek box |
| Subscription | A steady monthly fee | Keeping customers | Film streaming |
| Platform | A cut of each deal | Bringing both sides | Ride hailing, marketplaces |
| Data and advertising | Sellers pay to be seen | Trust, privacy | Social networks |

## 2. Network effects

There is a network effect when **each new user makes the service more useful to those already there**. The telephone is the oldest case: the first was useless, the thousandth made the other 999 more valuable. On a two-sided platform, buyers attract sellers and the reverse.

> [!EXAMPLE] Example 3: Possible matches
> **Data:** market A has 10 sellers and 100 buyers. Market B has 20 and 200.
>
> **Sum:** A: 10 × 100 = 1,000 pairs. B: 20 × 200 = 4,000 pairs. Twice the size, 4 times the possible matches.
>
> **Conclusion:** this is why a few platforms win big. But "possible" pairs are not "useful" pairs: a vegetable buyer needs only a few sellers nearby.

**A quick test:** if Cloud Creek's customers double tomorrow, what does an old customer gain? The vegetables taste the same. Only the delivery route is denser and so cheaper. That is **economies of scale**, not a network effect. Panels catch this mix-up most often.

## 3. Which side first?

1. **Narrow it:** one district, one product, one time slot, so that few people still feel like many.
2. **Be useful to one side even when the other is absent:** a harvest log helps growers before any order comes.
3. **Play one side yourself** at first: the cooperative buys from 24 households in advance.

> [!EXAMPLE] Example 4: Platform fees and margin
> **Data:** a box at VND 189 thousand costs 125 thousand when sold directly. On an assumed platform charging 15% of the price, the cooperative saves the payment fee of 6 thousand.
>
> **Sum:** platform fee 189 × 15% = 28.35. Contribution per box falls to 189 - 119 - 28.35 = VND 41.65 thousand, against 64 when sold directly.
>
> **Conclusion:** a platform is worth it if it brings enough new customers. Work out how many extra boxes make up the loss.

> [!TIP] Ask an old customer
> "If we had 1,000 more customers next month, what would you gain?" The answer tells you whether a network effect exists.

> [!WARNING] A common mistake
> Choosing a platform model because it sounds big. For a cooperative with one product, direct sales or subscription is usually far more realistic.

> Source: common knowledge of platform economics; the 15% fee is assumed, so look up each platform's real rates.`,"1vxqp8xrveu":`> Lesson question: **does selling directly make farmers richer, or can only better-off farmers sell directly?**

After this lesson, you can draw a research model with outcome, driver, condition and controls, then write a testable hypothesis *(CLO1, CLO2)*.

## 1. Four roles in one story

| Role | Question | In the Cloud Creek project |
| :--- | :--- | :--- |
| Outcome | What do we want to change? | Monthly household income |
| Driver | What do we do differently? | Joining the box scheme |
| Moderator | When is the effect stronger? | Whether the household has a smartphone |
| Control | What else moves the outcome? | Land, weather, market price |

The hypothesis from this table: *households in the box scheme gain more income than those outside it over the same period, and the gain is larger for households with a smartphone.* It could be wrong, which is why it is useful.

## 2. Learning from a study of Vietnam

Vu Huynh Quoc (Competitiveness Review) uses data on Vietnamese provinces from 2010 to 2022. The outcome is total factor productivity of the province. The driver is ICT. The conditions are quality of governance and infrastructure. The abstract reports that ICT raises productivity and that **provinces with better governance and infrastructure gain more**. You can borrow that frame and shrink it to one cooperative.

> [!EXAMPLE] Example 5: A condition changes the answer
> **Data:** suppose 12 households with smartphones gain VND 2.0 million and 12 without gain 1.2 million.
>
> **Sum:** overall mean (12 × 2.0 + 12 × 1.2) / 24 = VND 1.6 million.
>
> **Conclusion:** reporting only 1.6 hides those who gained little. A model with a condition shows who needs extra help.

> [!EXAMPLE] Example 6: The arrow may point backwards
> **Case:** Duc sees that members earn more and concludes the scheme works. My asks: "Or did only the better-off dare to join?"
>
> **Conclusion:** you need the income of both groups **before** joining. So the group records data before the pilot starts, not after.

> [!TIP] Draw an arrow, then try to erase it
> For each arrow, write another explanation of the same fact. Trust the arrow only when it has no rivals left.

> [!NOTE] Vietnam perspective
> Provincial data are available from the statistics office and suit the background section. Since 2025 there are 34 provinces instead of 63, so check that the two years you compare use the same borders.

> [!WARNING] A common mistake
> Drawing a ten-variable model for a nine-week project. Three or four you can measure beat ten you imagine.

> Source: Vu Huynh Quoc, Institutional quality and infrastructure as catalyst to the effects of ICT on provincial total factor productivity, abstract read, DOI 10.1108/CR-03-2025-0105. Household figures are assumed.`,i1h7kqa15e:_,"1m5bvy0qozf":`> Lesson question: **each box makes VND 64 thousand, so why does the first month lose money?**

After this lesson, you can compute contribution and break-even, then judge four kinds of feasibility *(CLO2, CLO3)*.

## 1. Taking one box apart

| Item | VND thousand per box |
| :--- | ---: |
| Price | 189 |
| Paid to growers: 5 kg × 15 | 75 |
| Packing | 12 |
| Delivery | 32 |
| Payment fee | 6 |
| **Contribution** | **64** |

Contribution is not profit yet. It must first cover the **fixed costs of VND 32 million a month**: two staff 20, software 4.8, promotion 6, other 1.2.

> [!EXAMPLE] Example 9: The break-even point
> **Sum:** 32,000 / 64 = 500 boxes a month, about 115 a week (a month has 4.33 weeks).
>
> **Check:** at 800 boxes: 800 × 64 - 32,000 = VND 19,200 thousand, a profit of 19.2 million a month.
>
> **Conclusion:** the initial VND 180 million comes back in 180 / 19.2 = 9.4 months if sales hold at 800. That "if" is the job of Chapter 5.

## 2. Four feasibility questions

| Kind | Question | Evidence from Vy's group |
| :--- | :--- | :--- |
| Market | Will anyone pay? | 24 of 240 paid in advance |
| Technical | Can existing tools do it? | Forms, payment codes, a spreadsheet |
| Operational | Can people and trucks cope? | At most 1,200 boxes a month |
| Financial | Is there cash until break-even? | 500 boxes a month needed |

> [!EXAMPLE] Example 10: Which item is most worth fixing?
> **Data:** cut delivery by 25% by delivering per building: 32 becomes VND 24 thousand.
>
> **Sum:** contribution 64 + 8 = 72; break-even 32,000 / 72 = 444 boxes, 56 fewer a month.
>
> **Conclusion:** one change in delivery does more than a new website. Look for an item that is both large and fixable.

> [!TIP] Pay yourself in the spreadsheet
> Many projects are "profitable" only because the founders' work is left out. Enter a real wage, even if unpaid for now.

> [!NOTE] Vietnam perspective
> Growers receive VND 15 thousand a kg instead of 11 from traders. For a cooperative, that higher price is not the first cost to cut; it is the reason the project exists.

> [!WARNING] A common mistake
> Dividing capital by contribution to get payback. Fixed costs must be taken off first.

> Source: break-even analysis is common knowledge; all Cloud Creek figures are assumed.`,"4p1hcyf01g":`> Lesson question: **going online uses no paper, so is it green already?**

After this lesson, you can put at least two environmental and one community indicator into the model, with a way to measure *(CLO3)*.

## 1. Technology has a footprint too

UNCTAD's Digital Economy Report 2024 says: the ICT sector emitted about 1.5% to 3.2% of global greenhouse gases in 2020; data centers used 460 TWh of electricity in 2022; making a 2 kg computer takes about 800 kg of raw materials; and only **24%** of digital waste is formally collected. "Digital" does not mean "clean".

## 2. Two columns: gain and harm

| The project reduces | The project adds |
| :--- | :--- |
| Wasted vegetables, because orders are known | Small delivery trips |
| Plastic bags, through reusable crates | Water for washing crates |
| Each family's market trip | New phones and printers |

> [!EXAMPLE] Example 11: Door to door against per building
> **Data:** 40 boxes a day. Door to door takes 60 km; dropping at 5 buildings takes 24 km. Assume a small truck emits 0.2 kg of CO2 per km.
>
> **Sum:** 60 × 0.2 / 40 = 0.30 kg per box; 24 × 0.2 / 40 = 0.12 kg per box, down 60%.
>
> **Conclusion:** the same change that cut costs in Lesson 3.5 also cuts emissions. Look first for changes that win on both sides.

## 3. Three indicators are enough

1. **Waste:** kg thrown away over kg harvested, target from 18% to 10% in a year.
2. **Delivery emissions:** km per box, read from the odometer.
3. **Community:** income of member households, and how many vulnerable households take part (elderly, no smartphone).

> [!EXAMPLE] Example 12: What is the 10% target worth?
> **Sum:** 40,000 kg × (18% - 10%) = 3,200 kg saved a month; at trader prices 3,200 × 11 = VND 35,200 thousand, or 35.2 million.
>
> **Conclusion:** cutting waste may bring in more than the box profit. The "green" part becomes the strongest part of the project.

> [!TIP] Record what gets worse
> A table of plus signs only makes graders suspicious. Name one thing that gets worse and how you reduce it, and the whole part becomes credible.

> [!NOTE] Vietnam perspective
> Outcome CLO3 of this course asks for strategies that always care for the environment, serve the community and develop society. This part therefore earns its own marks in the report and is not a decorative closing paragraph.

> [!WARNING] A common mistake
> Writing "the project helps protect the environment" with no unit of measure. If you cannot measure it, do not promise it.

## Exercises and self-check

1. Fill in the nine blocks for your project, then score each assumption on damage and doubt. Which must be tested first?
2. A product sells at VND 120 thousand with variable cost 85 thousand and fixed costs of VND 21 million a month. Find the break-even and the profit at 900 units.
3. Write two environmental and one community indicator for your project, with the data source and one thing that gets worse.

> [!NOTE] Answers
> Question 2: 21,000 / 35 = 600 units; 900 × 35 - 21,000 = VND 10,500 thousand, or 10.5 million. Question 1 passes when the top assumption concerns customers or supply. Question 3 passes when each indicator has a unit and someone to record it.

> Source: UNCTAD press release on the Digital Economy Report 2024, 10/7/2024. The factor of 0.2 kg of CO2 per km is assumed for practice.`,"1p2a87l8esr":"Business model","1p02vcn04n1":"A compact drawing of how value is created, delivered and captured.","1a6ctg8bqzr":"Riskiest assumption",gqv9uvcrzt:Y,"10h6o5gr0v4":"Network effect","233udmzgdmb":"Each new user makes the service more useful to existing ones.",watnsvf27x:$,"1ovtm0ojvsq":"Cost per unit falls as volume rises.","21us1sq3txr":"Moderator","1a5agoelyui":"A condition that makes an effect stronger or weaker.","1ipwtloleic":"Cloud Creek's survey funnel","1ivdybts1i8":"145 like it, 104 accept the price, 24 pay in advance.",lm3cvo0qid:J,gfjj1ze1e0:K,"1totb6jhr03":"Break-even point","248ieqlurxt":"Fixed costs over contribution; 500 boxes a month at Cloud Creek.","1fs7uvoupie":"Digital footprint","28mmaqse7f9":"Electricity, materials, e-waste and delivery trips caused by digital services.","1fs4xtb4nnf":"Why treat each block of the canvas as an assumption?",jhu4bhohu8:Z,"1a1jxjxxnz0":"Because the canvas is decoration",ot9ahif6em:ee,"91bkxk4lnr":"Because the lecturer has confirmed it","2fpmk0ebjdk":'Writing "we believe that" shows the group what evidence to look for.',"12hvggxxe2q":"Twice as many customers make Cloud Creek's route cheaper while the vegetables stay the same. What is this?","1ovi5wcs2wr":"A data monopoly",hcnt74nit3:te,"1bjkir5ohhm":"Cost per unit falls with volume. A network effect needs the value of the service itself to rise with users.","1o2ps8jjn8k":'In "joining the box scheme raises income, more so for households with a smartphone", what role does the smartphone play?',yb4gva4oa7:ne,"1leuq9ry0yw":"A condition that strengthens or weakens the effect",o1035wocjd:oe,ukclylhzvk:se,"1zh142sqm1g":"It is neither the outcome nor the main cause; it tells where the effect is largest.","1gydlxvd0q2":"Of 240 people, 145 like it, 104 accept the price and 24 pay in advance. Which figure should set initial capacity?","1unwx5z8tee":"Paying is real behavior, 24 / 240 = 10%. The larger figures are only words.","10fdb4hw7ir":"Price 189, variable cost 125, fixed costs 32,000 (VND thousand a month). How many boxes to break even?","1tip7h5vadk":"32,000 / (189 - 125) = 32,000 / 64 = 500.",ys6nscjqq2:ae,"2rtf0vej7":"The price is below variable cost",apbfcoja1n:ie,"1mzv19z642r":"Volume is not yet enough to cover fixed costs","10eu2badcc2":"It sells far above break-even","2686cz1uq98":"Positive contribution means each sale moves closer to break-even. It needs more volume or lower fixed costs.","190fs5m5sw8":"According to UNCTAD, about how much digital waste is formally collected?","1esz2vbvpz4":"About 24%",jk3oglhi1f:re,"28046h9uxm7":"About 3%","1stlno1i96x":"Most of the rest leaves the system. That is why the life of devices belongs in a digital project.","1dgxdzlhfq3":"Which project shows CLO3 on environment and community most clearly?",ixm3lbmfiu:he,"20f5hq868mu":"Measures waste, km per box and household income, with someone recording them","10e0t9atueu":"Promises to plant trees once profitable","1vym7tafn92":"Says digital technology does not pollute","1lbftzu6kdq":"Indicators, a way to measure and a person in charge turn a promise into a strategy.",bq5vtafgef:le,"1183cvfshej":"Attitude and participation (CLO4)","1yhmy1859ds":"Steady work on schedule, the group agreement kept, a table of contributions everyone accepts.",v4sh6hpl2w:ce,yoia0k875a:de,"12n7u7q86ij":"Quality of ideas (CLO2, CLO5)","2a265ukd207":"Own anonymous data, a spreadsheet with open formulas, assumptions stated and updated when news comes.","27dztc9wfc5":`> Lesson question: **computers were everywhere, so why did they once not show up in the productivity figures?**

After this lesson, you can present the evidence on ICT and growth fairly and give three reasons why results differ *(CLO1)*.

## 1. The puzzle and the answers

In the late 1980s the economist Robert Solow remarked that computers could be seen everywhere except in the productivity statistics. The joke gave its name to the **productivity paradox** and led to hundreds of studies. When there are many studies, look for a **meta-analysis**: a paper that gathers many results and checks whether "nice" results were published more often.

| Review study | What it gathers | Main finding |
| :--- | :--- | :--- |
| Cardona et al. (2013) | Overview of empirical studies | Most find a positive effect; method matters a lot |
| Polak (2016) | Over 800 estimates from over 70 studies | Strong publication bias; the true effect is far smaller than once reported |
| Stanley et al. (2018) | 466 estimates from 59 studies | Positive on average; mobile phones about twice as strong as landlines; little evidence for the internet |

The three do not clash. Together they say: **there is an effect, but smaller than advertised and uneven**. That is a safe sentence for your report.

> [!EXAMPLE] Example 1: How publication bias makes us too hopeful
> **Data:** suppose 10 studies measure one effect: 6 find 0.1 and 4 find 0.6. Journals publish the 4 "nice" ones and 1 low one.
>
> **Sum:** true mean (6 × 0.1 + 4 × 0.6) / 10 = 0.30; the mean you read (4 × 0.6 + 0.1) / 5 = 0.50.
>
> **Conclusion:** readers see an effect about 67% larger than the truth. Company success stories are filtered the same way.

## 2. Three reasons results differ

1. **Delay:** you buy machines this year; changing how people work takes years.
2. **Measurement:** better service at the same price does not show up in the data.
3. **Conditions:** skills, governance, infrastructure. A study of 62 countries for 2000 to 2006 (Yousefi, 2011) found ICT contributed a lot in high and upper-middle income groups but not in the lower-middle one.

> [!EXAMPLE] Example 2: Delay at Cloud Creek
> **Case:** in the first month of electronic slips, data entry rises from 40 to 65 minutes a day. Director Lanh wants to quit. By month three it is 25 minutes.
>
> **Conclusion:** judging in month one would call the technology harmful. Fix the measuring date in advance and say why.

> [!TIP] Read the meta-analysis first, single papers later
> One good review saves weeks and hands you a list of the original studies.

> [!NOTE] Vietnam perspective
> When those studies gathered their data, Vietnam was in the low or lower-middle income group. So do not use rich-country results as our forecast; look for studies of Vietnam, as in the next lesson.

> [!WARNING] A common mistake
> Picking the one study that says what you like. Knowing of a contrary one and leaving it out is hiding evidence.

> Source: Cardona et al., Information Economics and Policy (2013); Polak, Information Economics and Policy (2016); Stanley et al., Journal of Economic Surveys (2018); Yousefi, Economics of Innovation and New Technology (2011), abstracts read.`,"4t608pwsy4":`> Lesson question: **the digital technology industry sold USD 215 billion, so did Vietnam earn USD 215 billion?**

After this lesson, you can explain how ICT adds to productivity and tell "selling a lot" from "keeping a lot" *(CLO1, CLO2)*.

## 1. Breaking growth into parts

Output per worker grows from two sources: **more equipment per person**, and **better use of what is there**. The second is total factor productivity (TFP), written in the familiar way:

$$g_{Y/L} = \\text{more capital} + g_{\\text{TFP}}$$

The CSIRO team used data on Vietnamese firms and went further for 2015 to 2019:

| Source of growth | Percentage points a year |
| :--- | ---: |
| More capital per worker | 3.06 |
| Moving the technology frontier | 0.63 |
| Adopting technology | 3.25 |
| Efficiency of use | -1.31 |
| **Total (rounded)** | **5.64** |

The negative row is the one worth reading: firms take up technology fast, but many **do not use it well**. Had the laggards kept pace, growth could have been 6.95% instead of 5.64%. This is the opening for projects like yours: the gap lies in how technology is used, not in how many machines there are.

## 2. Selling much and keeping much

> [!EXAMPLE] Example 3: From revenue down to value added
> **Data:** in 2025: digital technology industry revenue about USD 215 billion, exports USD 172 billion; core digital value added about USD 43.3 billion.
>
> **Sum:** exports / revenue = 172 / 215 = 80%. Value added / revenue = 43.3 / 215 = 20%.
>
> **Conclusion:** the two sources differ in scope, so 20% is only a rough guide. The picture is still clear: most of the value is imported parts, assembled and shipped out.

> [!EXAMPLE] Example 4: When one industry sneezes
> **Data:** in 2024 electronics made up over 32% of digital value added. Suppose it falls by 10% because the world buys less.
>
> **Sum:** 32% × 10% = 3.2%. The other parts must grow 3.2 / 68 = 4.7% just to stand still.
>
> **Conclusion:** this has happened: the statistics office explains the flat share of 2022 and 2023 by weak world demand for electronics.

By province the tilt is even clearer: Bac Ninh 46.30%, Thai Nguyen 29.53%, Phu Tho 22.71%, Hai Phong 22.28%, while 26 of the 34 provinces lie between 6% and 10%. So "the digital economy" may be factories in one place and phone orders in another.

> [!TIP] Always ask "how much stays?"
> It works for a country, a province or a cooperative: of each 100 in revenue, how much becomes wages, profit and tax here?

> [!NOTE] Vietnam perspective
> The Ministry of Science and Technology says the share of value kept by Vietnamese firms must rise. In the first ten months of 2026 industry revenue was an estimated USD 254.6 billion, up 53%. That fine figure tells of goods passing through, not yet of what stays.

> [!WARNING] A common mistake
> Adding a parts factory's revenue to an assembly plant's revenue. The same chip is counted twice.

> Source: CSIRO, Technological change in Vietnam (2021), summary report; Ministry of Science and Technology as quoted by CafeF on 10/11/2026; statistics office releases of 6/1/2025 and 5/1/2026.`,hlyty1aj87:ue,q727sl8zlm:me,"4lfzde9v6e":"Productivity paradox",qtumppu7fd:pe,"16qospvzmib":"Meta-analysis","1xtdbxgeizu":"Gathers results of many studies and checks publication bias.","1lmx6zu7a7m":"Growth from better use, not from more capital or labor.","2aicj4kwa13":"Vietnam's weak spot, by CSIRO","1aiy2176nps":"Efficiency of using technology: -1.31 points a year, 2015 to 2019.","1ynhlqybj3h":"Revenue and value kept","28g2o4tnfvs":"Selling much is not keeping much: imported parts are in the revenue too.",fho9c7sm1s:fe,"2c5jm4s9ja8":"Change in the project group minus change in the comparison group.","16lqv17tlo0":"Assumption behind it","12ear982bhn":"Without the project the two groups would move in parallel.",elmryp35yy:ge,gnovern3kk:we,"1dmt0au26g5":'What is the "productivity paradox"?',"16tc0kcbse4":"Computers make people lazy","2e3ph2sswd8":"Poor countries raise productivity faster than rich ones","25o2ngayrjt":"Technology spread widely but was hard to see in productivity data","28w5r9g260t":"Productivity falls when computers cost more","1t2r0d5sufo":"Delay, measurement and conditions are the usual explanations.",azzcf679v3:ye,"2dxip3m5c9g":"Positive on average, smaller than once reported and uneven","11r3ovh1nu8":"ICT has no effect at all",ecq162mog1:be,qg9wjbkeg9:ve,c00c8jg2j6:ke,"1z6sy3ar0f4":"Digital industry revenue is USD 215 billion and core value added USD 43.3 billion. What does the gap mainly show?","10mrh9tkiva":"The data are faked","1hkn7o6qjs":"Most revenue is parts and inputs bought from elsewhere","24tg00usuf1":"The industry is losing money","1fiif61vffm":"Taxes are too high",yzdm05s5m9:Te,"1ggmppfgod7":"According to CSIRO, which part pulled down Vietnam's productivity in 2015 to 2019?","1etcb8jtyvx":"Adopting technology",vecwgyhkme:xe,"1jhwc1mdxv5":"The technology frontier","16vqnap211b":"Efficiency of using technology",o5ho09wnyo:Ae,dzfpy9i6s9:Ce,"25ij4hm0fls":"1.6",fll01fmmxb:"1.0","72bhc6z180":"0.7",u7b3hmdyga:"0.9","120v1x77dme":"(9.4 - 7.8) - (8.4 - 7.7) = 1.6 - 0.7 = 0.9. Taking 9.4 - 8.4 = 1.0 forgets the starting gap.",ef2j7lpnhk:De,lkq8mj2esh:je,"1lk6u9anhuj":"Income is recorded monthly","2ecsbm3k5aq":"A new road opens only in the project group's area","1pwjxt5k3fu":"Some households gain more than others",dvkt4k2i28:Ee,ucajuosd1u:Ne,"28kb1iucbbf":"Internet use is associated with higher income","152tqw5nx69":"The internet raises income in every province",eurk8rncea:qe,"1cuco76dx2w":"Give free internet and everyone gets rich","1gdxwf5v85z":"This is step 3: moving together. Rich provinces may have more users because they are rich.","2d8kc4uh2h2":"Which statement of limits is best?","12rdsob6om9":"Time was short, so the work has many faults",kmupp1tvso:We,c64ioqgvcn:Ie,"1qfoqo98gdv":"Readers may judge the limits themselves","2gn8zach2un":"It names the cause and direction of error, so readers know how to adjust.",g3u3cfr0uj:Pe,"9dyeuwuak":`> Lesson question: **the trend line fits the past beautifully, so it forecasts well, right?**

After this lesson, you can forecast orders with a trend line and measure the error on weeks the model has never seen *(CLO2, CLO5)*.

## 1. Sixteen weeks at Cloud Creek

The file pilot_orders.csv lists boxes sold each week. In week 9 a storm kept the truck from finishing its route.

| Week | 1 | 2 | 3 | 4 | 5 | 6 | 7 | 8 |
| :--- | ---: | ---: | ---: | ---: | ---: | ---: | ---: | ---: |
| Boxes | 54 | 69 | 70 | 74 | 87 | 86 | 89 | 106 |
| **Week** | **9** | **10** | **11** | **12** | **13** | **14** | **15** | **16** |
| Boxes | 80 | 96 | 100 | 110 | 122 | 128 | 134 | 143 |

## 2. Hide the exam paper

To learn whether you forecast well, do not show the model the answers. The group uses only **weeks 1 to 12** to draw the trend, then predicts weeks 13 to 16 and compares. In a spreadsheet, FORECAST.LINEAR or TREND does the sums.

> [!EXAMPLE] Example 3: The trend line and its error
> **Data:** line from the first 12 weeks: boxes = 58.56 + 4.08 × week.
>
> **Sum:** forecast for weeks 13 to 16: 111.6; 115.7; 119.8; 123.8. Actual: 122; 128; 134; 143. Errors: 8.5%, 9.6%, 10.6%, 13.4%; mean 10.5%.
>
> **Conclusion:** the model is too low in all four weeks, and more so further out. Errors on one side mean the model is missing something: the storm week pulled the line down.

> [!EXAMPLE] Example 4: Against the lazy guess
> **Data:** the lazy way: predict week 12's value every time, 110 boxes.
>
> **Sum:** errors 9.8%, 14.1%, 17.9%, 23.1%; mean 16.2%.
>
> **Conclusion:** 10.5% beats 16.2%, so the trend line earns its keep. A model that cannot beat the lazy guess should not go into the report.

Once graded, the group refits the line on all 16 weeks: boxes = 53.3 + 5.11 × week, giving about 156 boxes in week 20. The plan uses **about 140 to 172**, 156 plus or minus 10%, since the measured error is about 10%.

> [!TIP] Log the unusual separately
> The "note" column with "storm" in week 9 tells the group why the model was low. Never delete an odd figure; write the reason beside it.

> [!NOTE] Vietnam perspective
> Tet makes demand surge and then collapse, and its solar date moves every year. The 16 weeks contain no Tet, so this model knows nothing of it. Say so and ask experienced sellers.

> [!WARNING] A common mistake
> Extending the line to 200 weeks. The district does not have endless offices and the truck carries only 1,200 boxes a month.

> Source: pilot_orders.csv is simulated; linear regression and mean absolute percentage error (MAPE) are common knowledge.`,"1h3yorzkfvm":`> Lesson question: **the project gains VND 291 million in the middle case, so go ahead?**

After this lesson, you can build cash flows for three scenarios, compute net present value and justify a decision by risk *(CLO2, CLO3)*.

## 1. From boxes to cash

Up-front spending is **VND 180 million**: ordering system 90, reusable crates 40, training 20, launch 30. Each box contributes VND 64 thousand; fixed costs are VND 32 million a month.

| Scenario | Boxes a month: years 1, 2, 3 | Yearly cash flow (VND million) |
| :--- | :---: | :---: |
| Low | 450; 550; 600 | -38.4; 38.4; 76.8 |
| Middle | 600; 800; 900 | 76.8; 230.4; 307.2 |
| High | 750; 1,000; 1,150 | 192.0; 384.0; 499.2 |

## 2. Why discount?

A million next year is worth less than a million today, because money today can earn and because the future is uncertain. At 12%, divide year t by 1.12 to the power t, add up and subtract the capital. The result is **net present value (NPV)**.

> [!EXAMPLE] Example 5: NPV of the three scenarios
> **Middle:** 76.8 / 1.12 + 230.4 / 1.12² + 307.2 / 1.12³ - 180 = 68.6 + 183.7 + 218.7 - 180 = 291.
>
> **Low:** -34.3 + 30.6 + 54.7 - 180 = -129.
>
> **High:** 171.4 + 306.1 + 355.3 - 180 = 653.
>
> **Conclusion:** units are VND million. The low case is only 150 to 300 boxes a month below the middle, yet the project swings from a gain of 291 to a loss of 129.

> [!EXAMPLE] Example 6: Weighing by probability
> **Data:** the group sets probabilities: low 30%, middle 50%, high 20%.
>
> **Sum:** 0.3 × (-129) + 0.5 × 291 + 0.2 × 653 = -38.7 + 145.5 + 130.6 = VND 237 million.
>
> **Conclusion:** the average looks good, but the cooperative runs this project only once. If a loss of VND 129 million wipes out the shared fund of 62 households, the average comforts nobody.

> [!TIP] Find the number you must believe
> Instead of "how many will we sell?", ask "how many must we sell to avoid a loss?" Then ask whether you believe it.

> [!NOTE] Vietnam perspective
> The 12% is chosen for study. In a real report take the cooperative's borrowing rate plus a margin for risk, and note the date you asked the bank.

> [!WARNING] A common mistake
> Setting the low case as "the middle minus 5%". A low case must be a bad story that could really happen, such as losing two office buildings at once.

> Source: net present value is common financial knowledge; all project figures and probabilities are assumed.`,"191852t0dpd":`> Lesson question: **everyone is busy and the work is still late, so where is the delay?**

After this lesson, you can break down work, find the critical path, assign clear roles in a team of four and track weekly *(CLO4, CLO5)*.

## 1. Two plans, do not mix them

Your work has a **team plan** (nine weeks, ending in a report) and a **project plan** (for the firm to carry out, ending in a working service). The report must contain the second; the group file keeps the first.

## 2. From big tasks to the critical path

| Task | Content | Weeks | After |
| :---: | :--- | ---: | :---: |
| A | Agree with growers, sign first customers | 2 | |
| B | Set up order page and data table | 4 | A |
| C | Buy crates, write packing steps | 3 | A |
| D | Train 24 households | 2 | C |
| E | Trial with 20 customers | 1 | B, D |

> [!EXAMPLE] Example 7: Finding the longest path
> **Sum:** A, B, E: 2 + 4 + 1 = 7 weeks. A, C, D, E: 2 + 3 + 2 + 1 = 8 weeks.
>
> **Conclusion:** the critical path is 8 weeks and runs through crates and training, not the website. The website may slip 1 week without harm; training 1 day late makes the project 1 day late.

\`\`\`
Week        1   2   3   4   5   6   7   8
A           ##  ##
B                   ##  ##  ##  ##  ..
C  (key)            ##  ##  ##
D  (key)                        ##  ##
E  (key)                                ##
\`\`\`

## 3. Who is responsible?

| Task | Vy | Duc | An | My |
| :--- | :---: | :---: | :---: | :---: |
| Interview growers and customers | Advises | Does | Accountable | Informed |
| Financial spreadsheet | Accountable | Advises | Informed | Does |

Each row has **exactly one accountable person**. With two, everyone assumes the other is on it when things slip.

> [!EXAMPLE] Example 8: The fifteen-minute meeting
> **Case:** the group used to meet for 90 minutes and leave unsure of tasks. Vy changes it to three questions each: what is done, what is stuck, what will you deliver and on which day.
>
> **Sum:** 4 people × 75 minutes saved = 300 minutes, or 5 working hours a week.
>
> **Conclusion:** the minutes need three columns: task, person, date. They also serve as evidence for the group work mark.

> [!TIP] Set an internal deadline three days early
> Putting a report together always takes longer than planned. Those three days are a cushion for the whole team, not for the latecomer.

> [!NOTE] Vietnam perspective
> A real schedule avoids Tet, exam season and the rainy season of the growing area. Ask Director Lanh "Which months can growers not attend training?" before drawing the chart.

> [!WARNING] A common mistake
> Writing a task as "do chapter 3". A task you can hand out has a product: "break-even table with formulas, Thursday, My".

> Source: work breakdown, critical path and role assignment are common project management knowledge; durations are assumed. Course PROJ01 on this platform goes deeper.`,"23azn4g8fon":`> Lesson question: **when should you stop a project the whole team loves?**

After this lesson, you can build a risk table in money and design stopping gates for the project *(CLO3, CLO5)*.

## 1. A risk table with numbers

| Risk | Chance | Damage (VND million) | Expected | Response |
| :--- | ---: | ---: | ---: | :--- |
| A storm ruins one harvest | 40% | 25 | 10.0 | Staggered planting, two areas |
| A large building cancels | 25% | 60 | 15.0 | No building over 20% of orders |
| Customer data leak | 5% | 120 | 6.0 | Collect less, lock files, delete on schedule |
| Growers sell elsewhere when prices rise | 30% | 30 | 9.0 | Floor price and season bonus |

The expected column adds up to **VND 40 million**, a hint for the reserve fund. Do not look only at that column: a data leak has the smallest expected value but may destroy trust that cannot be bought back.

## 2. Capital in two stages

Rather than spend VND 180 million at once, Cloud Creek spends 60 on a 16-week pilot. At its end stands a **stopping gate**: meet three conditions and go on with the remaining 120, miss one and stop or fix.

| Condition | Threshold set in advance | Result at week 16 |
| :--- | :--- | :--- |
| Orders in the last four weeks | At least 500 boxes | 527, met |
| Income of member households | Double difference of at least VND 0.5 million | 0.9, met |
| Waste | Below 13% | 12%, narrowly met |

> [!EXAMPLE] Example 9: What is the gate worth?
> **Data:** NPV of the three cases: low -129, middle 291, high 653, with chances 30%, 50%, 20%. With a gate the low case loses only 60.
>
> **Sum:** no gate: 237. With a gate: 0.3 × (-60) + 145.5 + 130.6 = 258. The gate is worth VND 21 million and cuts the worst loss from 129 to 60.
>
> **Conclusion:** a pilot is not hesitation. It buys information cheaply. This sum ignores the cost of delay, so say so.

> [!EXAMPLE] Example 10: When money already spent pulls you on
> **Case:** suppose week 16 shows only 390 boxes. Duc says: "We have spent 60 million; stopping would waste it." An replies: "That 60 is gone either way. The question is whether the next 120 is worth it."
>
> **Conclusion:** set the threshold with a cool head, before you fall in love with the project.

> [!TIP] Imagine it has already failed
> Before handing in the plan, each person writes for five minutes: "A year later the project failed because..." You will have a truer list of risks than any template.

> [!NOTE] Vietnam perspective
> In a cooperative the decision to go on belongs to the members, usually at a meeting. Put the time to consult 62 households into the plan and prepare a one-page summary free of jargon.

> [!WARNING] A common mistake
> Setting the threshold after seeing the results. Then any number "passes".

## Exercises and self-check

1. Write five assumptions of your project, each with its four parts, and circle the one most likely to fail.
2. Capital VND 100 million, cash flows of 40, 50 and 60 million over three years, 10% discount rate. Compute NPV.
3. Draw five project tasks with durations and order, find the critical path, then write three gate conditions.

> [!NOTE] Answers
> Question 2: 36.4 + 41.3 + 45.1 - 100 = VND 22.8 million. Question 1 passes when each assumption says what would break it. Question 3 passes when conditions have a number and a date.

> Source: risk management and stage gates are common knowledge; probabilities, damages and results are assumed.`,"2g7m6mp5xpo":"A complete assumption",i0kz8rfzb9:Le,ctxvwj12iu:Se,"2exkto4tttn":"The share must be multiplied by 1.164 each year from 2025 to 2030.","1d3iuo00wxs":"Percentage points and percent",qctutjvpem:Ve,"1k3sxcmb0ld":"Held-back data","2ab2yjq4lx3":"Data the model has not seen, used to grade the forecast.","19z2qefp6xo":"The mean absolute error in percent.",gkn5nrc0bl:Oe,"1coylkzwp5j":"Critical path","1fu0jv3zpqx":"The longest chain of tasks; a day lost here delays the whole project.","1x8cfybn22r":"Stopping gate","28h2kkn0rzf":"Conditions written in advance for going on, fixing or stopping.","1q57ab3dspc":"Sunk cost","2ecjmnthlr7":"Money already gone, so it must not decide the next step.","213hoxkd8y7":"What is the most important part of a forecast?","14c3rbgigbb":"The final number",yul60svy0z:ze,p22ec2yj5i:Me,"1lk4k7aswx7":"The software used","1sfrdu8uwey":"The number holds only if the assumptions do. Clear assumptions let others comment and update.","2eaoird7dmz":"The digital share rises from 13.17% to 14.02%. Which statement is right?","107ubx04kwh":"Up 0.85 percentage points","1ge7krw533f":"Up 0.85%","66z2ssda8g":"Up 14.02%","1e6ipdqyzdc":"The digital economy grew 6.5%",cawoakqhmk:Re,"1yy86h2dpb":"A model errs by 10.5% on four held-back weeks and the lazy guess by 16.2%. What do you conclude?","2gcwl69wt7d":"Drop the model, it still errs","1jkml5yfpf":"Use the model with a range of about 10%","1j5pujvco7g":"Use the lazy guess, it is quicker","1urtto97itq":"Write that the model is 100% right","8hy0t3ev57":"It beats the simplest method and its error is measured, so it can be used with a range.","1kv2cjmss94":"Why keep back the last few weeks when testing a forecasting model?","98rsq4tzt5":"To shorten the table",na7vwxk13r:Be,"1vdb98t8dq5":"To make the line steeper","26t0epza9s6":"To learn how well it predicts what it has not seen","1mhp50369v0":"Fitting the past is easy. What we need is the future.","16sa3ljts3u":"Capital VND 100 million, one cash flow of 121 million a year later, 10% discount. What is NPV?",bpuf8zlqym:Ge,"29a6ux2mw82":"VND 0","1xscfbls1g6":"VND 33 million","1fr3yuu508m":"VND 10 million","6o7ni0lt7o":"121 / 1.10 - 100 = 110 - 100 = 10. The 21 is before discounting.","21pp8cbgo7o":"Task B can slip 1 week without delaying the project. What does this mean?",mpc9hyv1o1:Fe,"1nyself5uit":"B is on the critical path","25lucyge869":"B has 1 week of slack and is off the critical path",xh0uvk7ypa:Xe,"1lkh3rxskmb":"B must still be done, but attention goes first to the longest chain.","2asybzpijg9":"How many people should be finally accountable for each task?","9gdew8vazh":"Exactly one","1nxmtk1hepe":"The whole group","2ej4ojcdvn2":"Two, to help each other","1cbhqdawizl":"Nobody","1spy7bjtyxd":"Many can do the work, but one person answers when it is late.","1wiu4bsntwa":"A pilot cost VND 60 million and missed the threshold. Which reason should guide the next step?",ek914ts6s3:He,rtdd0ahxf7:Qe,w5dsux6vl3:Ue,vxzmekpyg:_e,"245vfz0j08r":"The 60 million is a sunk cost. Only the future can still be changed.",v4rfmp84qj:Ye,"1zsmyts7nqc":"Content (CLO1, CLO2, CLO3)","1im1bxzq25h":"All five parts, sourced figures, break-even, the bad case, effects on environment and community.","1vyqz9pujve":"Structure and slides (CLO4)","1vnaro0brxh":"One idea a slide, titles that state findings, large text, sourced images.",kujwco86s2:$e,"25ftdi8atyq":"Clear speech, no reading from slides, opening with a person and a number.",xmk30keajv:Je,"163lt7acssh":"Eye contact, answer first and explain after, honest when not knowing.","1fcz0rrzl6":"Timing (CLO4)","1p6vzqs8zz6":"15 minutes, within 1 minute either way.","1e4ja61r781":"Team coordination (CLO4)","2bix0iywsf1":"Everyone speaks, smooth handovers, each understands the others' parts.","1m6taz71krl":`> Lesson question: **at which sentence of your introduction will a busy reader stop?**

After this lesson, you can write a short problem statement with data, the gap and who bears the loss *(CLO1, CLO3)*.

## 1. From the country down to the vegetable bed

The syllabus calls this part "the need". Many reports spend three pages on the digital age before reaching the problem. Write it as a funnel: one broad sentence, then narrower, ending with a real person.

| Sentence | Its job | At Cloud Creek |
| :---: | :--- | :--- |
| 1 | Setting | The digital economy reached 14.02% of GDP in 2025, yet agriculture adds only 0.13%. |
| 2 | Present state | 62 households sell 40 tonnes a month to traders at VND 11 thousand a kg. |
| 3 | Gap | 18% is thrown away because growers pick before they know who will buy. |
| 4 | Consequence | VND 79.2 million is lost each month, or VND 1.28 million per household. |
| 5 | Project question | Can pre-ordered boxes reach 800 a month by year two with at most VND 180 million of capital? |

> [!EXAMPLE] Example 1: The price of doing nothing
> **Sum:** 79.2 × 12 = VND 950 million a year. Cutting waste from 18% to 10% saves 3,200 kg × 11 = VND 35.2 million a month, or 422 million a year.
>
> **Conclusion:** the problem costs VND 950 million; the part within reach is about 422. Give both figures so you do not promise too much.

## 2. Find the cause before praising the solution

> [!EXAMPLE] Example 2: Asking "why" five times
> **Case:** why is it thrown away? Nobody buys it all. Why? Growers pick more than needed. Why? Traders give the quantity only that morning. Why? They do not know what their buyers need either. Why? Nobody asks buyers in advance.
>
> **Conclusion:** the root cause is **missing advance orders**, not a missing app. Even a paper form two days ahead hits the spot.

> [!TIP] Test it on an outsider
> Read your introduction to a family member. If they can retell who is losing what, it works.

> [!NOTE] Vietnam perspective
> Policy gives you one sentence of setting, not three pages. Quote one target tied to your topic, such as support for at least 500,000 small and medium firms by 2030, and move on.

> [!WARNING] A common mistake
> Writing the problem as "the cooperative has no app". That is a solution dressed up as a problem, and it locks out every other option.

> Source: statistics office 5/1/2026; Decision 1033/QD-TTg via Bao Dau tu 12/6/2026; Cloud Creek figures are assumed.`,"1tcvlfe5kz4":`> Lesson question: **"awareness must be raised": by whom, with what, and done when?**

After this lesson, you can propose a direction tied to one bottleneck, with an owner, a cost and an indicator *(CLO1, CLO3)*.

## 1. Bottleneck first, proposal second

At a VCCI forum in August 2026 speakers listed the bottlenecks: institutions, infrastructure, data, capital, people and access for small firms. The table pairs each with a direction. The "at firm level" column is where your project can contribute.

| Bottleneck | National direction | At firm level |
| :--- | :--- | :--- |
| Institutions | Controlled trials, clear rules | Comply from day one, keep clear records |
| Infrastructure | 5G for 99% of people, rural logistics | Share trucks, cold storage, pick-up points |
| Data | Data exchanges, open data with shared standards | Record in a common format, keep it exportable |
| Capital | Support tied to conditions and results | Two-stage capital with a gate |
| People | Basic digital skills, at least 10 million course completions | Job-based training, the young helping the old |
| Small firms | Low-cost shared tools | Start with tools already in hand |

## 2. Pattern for a usable proposal

A full proposal has six parts: **who** does **what**, **with which resources**, **by when**, **measured how**, and **who may lose**. The last is most often forgotten.

> [!EXAMPLE] Example 3: Repairing an empty proposal
> **Case:** first draft: "Digital transformation in agriculture must be stepped up." Revised: "The provincial cooperative alliance lets 20 cooperatives share one order form for 12 months with VND 15 million each, and continues if waste falls by at least 3 percentage points. Possible losers: small traders, so invite them to do the deliveries."
>
> **Sum:** 20 × 15 = VND 300 million. If each is like Cloud Creek, 3 points of 40 tonnes is 1,200 kg, or VND 13.2 million a month. Measured by growers' gains, the support pays back in about 1.1 months.
>
> **Conclusion:** the revised version can be argued with, and that is its strength. Nobody can argue with an empty sentence because it says nothing.

> [!EXAMPLE] Example 4: Three proposals compete for VND 300 million
> **Data:** shared order form: 20 cooperatives, 1,240 households. One cold store: 180 households. Digital skills course: 600 people, 25% still using it after three months.
>
> **Sum:** cost per person really reached: 300,000 / 1,240 = 242; 300,000 / 180 = 1,667; 300,000 / 150 = 2,000 (VND thousand).
>
> **Conclusion:** cheapest is not always best, since each household gains a different amount. The table opens the discussion; it does not close it.

> [!TIP] One good proposal beats ten
> Choose one to three proposals and write all six parts. A list of ten bullets shows the group has not chosen.

> [!NOTE] Vietnam perspective
> The Law on Digital Transformation took effect on 1/7/2026. When proposing at state level, check whether your idea is already in the law or among the 15 task groups of Decision 1033. If so, write about how to do it and how to measure it.

> [!WARNING] A common mistake
> A proposal with no tie to the analysis before it. Each must point back to a finding, with its page in the report.

> Source: Nguoi Dua Tin 14/8/2026 on the VCCI forum; Law on Digital Transformation 148/2025/QH15; Decision 1033/QD-TTg via Bao Dau tu. Costs in the examples are assumed.`,bafk0vmwa9:Ke,yx0qyveo9l:Ze,ytybxh9nlr:et,"14wpgouy4wn":"Problem statement","277qjz4co1b":"Setting, present state, gap, consequence, question.","19wkk02e4g6":"A solution dressed as a problem","49yzreq6e1":'"There is no app" is not a problem; wasted vegetables are.',"1q0zmmwy1zy":"Six parts of a proposal","26fld8t5hjo":"Who, what, resources, when, measure, who may lose.",xkkmuxw52y:tt,h92nvxwwmq:nt,"1pkvnmt8dxz":"Sensitivity analysis",vx92zrk99w:ot,"10pppzyaha5":"Summary page","11ecq2gkmxr":"First in the report, written last, enough to decide on.","22jhf3oj53v":"Number log","1z3knfidq0k":"One row per key figure, with its source and where it is used.",axm41i1pxo:st,huv8k1acts:at,"96t3krcvxl":"When you do not know","97v5wcw7ls":"Say so, give the closest thing you know, say how you will find out.","20s28dku9eo":"Which sentence is a problem and not a disguised solution?","1g104dqromn":"The cooperative has no website",pv1w42r4p8:it,"1z70hxe4rz6":"18% of vegetables are thrown away monthly because demand is unknown","2a7ko60g1lm":"There is no modern management system","1jbzy672l6v":"It names the loss and the cause and leaves many solutions open.",swz73o4zng:rt,"2336t7yjjtx":"20 cooperatives share an order form for 12 months, measured by waste","1p8drqkl9jt":"Raise public awareness of the digital economy","17jgebeustu":"Invest heavily in modern infrastructure","61ziidk2sy":"All parties should cooperate more closely",p9gmbzlg21:ht,"1gi7k1tdmcs":"Weights are 60% and 40%. X scores 3 and 5, Y scores 4 and 2. Which result is right?","1tazm7io1kv":"Y wins, 3.8 to 3.2",cz2klgfxin:lt,"26hgjtox7l":"A tie at 4.0","23063i3emne":"X wins, 8 to 6","1esxezsj5y6":"X = 0.6 × 3 + 0.4 × 5 = 3.8; Y = 0.6 × 4 + 0.4 × 2 = 3.2. Adding up to 8 and 6 ignores the weights.","11ojtbcac09":"A small change of weights changes the winner. What should the report do?","2b2ekhiuetg":"Hide the second table","6a5yy4b7so":"Drop the score table","2a1q9kepbqw":"Adjust the scores so your favorite always wins",lghmjctnk7:ct,uw153y0cni:dt,"24zkygs8f5m":"When should the summary page be written?","2a6a04a5wy3":"Before choosing the topic","1ly267oi0uh":"Right after the survey","22lnm30up91":"It is not needed","15wt2eucncv":"After the other parts are finished","1s8qtvq9eu2":"Only with final results and proposals can you sum up correctly.","1n4nss8rxsf":"An AI tool suggests a paper that fits perfectly. What must you do before citing it?","20oj40xlhye":"Cite it, since AI has read many papers",d88dodmbpm:ut,"1blxx7jfrey":"Open the original, read it and check that it says so",tfpyyf37tx:mt,attogzslq3:pt,"1oprccc1cg8":"The panel asks about tax, which your group has not studied. Which answer is best?",rrchwbseoc:ft,nx1yfn2wse:gt,"5upzhzg395":"Probably no tax is due","1geee7x46j8":"Next question, please","1b1nae2mph3":"It is honest and shows how you would find the answer.","1brmorlq889":"What should a good slide contain?",r8g7yrfbom:wt,"25tmd2a2l2x":"One statement and the evidence for it","1ojrjrqp4zy":"At least five charts","1u3azstp57":"Animation on every line","6dar1tn84v":"Listeners cannot read a page of text and hear you at once.",vnu161a389:yt,"208ah63mgbd":"Structure (CLO4)","137bpy48np3":"Six balanced parts and a summary page with clear links.","1b1ksi9bh8b":"Content of the parts (CLO1, CLO2, CLO3)","274bj2nepjo":"Technology trends correct, real data, right feasibility and forecast sums, a strategy with environmental and community indicators.","137068wpkb3":"Argument (CLO1, CLO2)","1k960jim282":"At least three options, weights tested, conclusions as strong as the evidence and no stronger.","1frp3k6565e":"Conclusion (CLO3, CLO5)","40jg9mnw36":"Answers the opening question, states limits and direction of error, names the next step.","8wut7c80x3":"Format and citation (CLO4)","1hqx6tvzm0r":"Few errors, at least eight sources in APA 7, AI help stated and contributions listed.","20j8iegtqhc":"What is a firm's value added?","1xbz9qhaqje":"All the money customers pay","2fz2850czhw":"Profit after tax","23jbscax1ir":"Revenue minus inputs bought from others",eb38lv0whl:bt,"2d7qjmb4f9i":"Because inputs are subtracted, value added sums to GDP with no double counting.","1b1lqlqtiuo":"Paper A says digital is 14% of GDP; paper B says another country has 35%. What should you do first?",m9zh94roqy:vt,"18jh1osii4r":"Conclude that the other country is 2.5 times as advanced","1kn37gmx9ag":"Average the two figures","1ersbnm8t5m":"Drop both, as the press cannot be trusted","1xdn8wjptmi":"Core and broad measures can differ more than threefold within one country.","21wu6c66vrd":"What is a network effect?","29pte64wncf":"The network is faster on an expensive plan","1uum033xruw":"More users make the service worth more to other users",lvlqc1zswb:kt,"1ksyholcmy8":"Ads spread on social media","1hs5wxe7ixd":"Falling cost with volume is economies of scale, a different thing.",z2w52pc7hb:Tt,"1u6gp2ekd24":"24,000 / (200 - 140) = 400. Taking 24,000 / 200 = 120 forgets variable cost.","21mew6lshfp":'Why is the number who pay ahead usually stronger evidence than the number who "like it a lot"?',"20autlc06b2":"Because it is always larger","1q0dtwslhvs":"Because they never quit","25fzbbfoo4t":"Because all surveys are wrong",rhstfeig0r:xt,l029ed2chi:At,"28mmk75uekl":"Sales in the project group go from 40 to 52 and in the comparison group from 42 to 47. What is the estimated effect?","1tg532ha3c9":"(52 - 40) - (47 - 42) = 12 - 5 = 7. The 5 would have happened without the project.","1nxctlihssk":"Electronics revenue rises 30% but value kept hardly changes. What explains it best?","2fn98xy3bte":"Imported parts rose almost as much as revenue","1ohqrfob2p0":"Workers took more leave",xo9lgwa0q6:Ct,y6lirgqz51:Dt,qdm3nx0pqf:jt,"16h18vgk5qx":"Which thresholds should be written before a pilot starts?",n6h821cyqk:Et,"58qmjwl08h":"Conditions for going on, fixing or stopping",dejspyxb3d:Nt,"2dlcfj7gcqu":"Who will be rewarded",qp7ktjrpc2:qt,"22n3mviq2jr":"Which environmental section is worth most?","1jqftl8vba":"A strong commitment to the environment","2d9oolsaz3a":"A leaf printed on the packaging","2cugbd2k2w4":"Waste down from 18% to 12%, weighed weekly and logged","1blek30n4pn":"A claim that digital technology is always clean","28cmp8dufn2":"It has a baseline, a result and a method others can repeat.","92d28nq8j5":"Capital VND 50 million, 33 million a year for two years, 10% discount. Which conclusion is right?",j7pzsjqf61:Wt,"26i74sn0x9j":"NPV is 0",vqar42atut:It,m198rtr5ap:Pt,"2971ges3y8n":"33 / 1.1 + 33 / 1.21 - 50 = 30 + 27.3 - 50 = 7.3. The 16 is before discounting.","2ag1y8rv2i7":"By the market failure argument, when should the state support an activity?",yqimwwn4ek:Lt,"22i6e6ymyhf":"Whenever a firm asks","177kw1lx73q":"When the activity is in fashion",yrcld243is:St,vyebsdhzt:Vt,b5qt6b11jh:Ot,"22vj4fi6bh5":"The most expensive task","1bemz7fxc10":"The longest chain of tasks, setting the earliest finish","1rusuiqspdh":"The list of biggest risks",dp7d8e045:zt,dmxyckxirw:Mt,"9xd5a3qwda":"P takes 3 weeks; then Q (4) and R (2) run in parallel; last S (1) after both. What if R is 1 week late?",bq2evegzvc:Rt,egw6ev1o41:Bt,"1c2dgd0ltnd":"The project ends in 10 weeks","1e93bn77f6u":"R must be dropped","1x87cxelfmx":"The critical path is 3 + 4 + 1 = 8. The path through R is 6 with 2 weeks of slack, so 1 week late does no harm.","1jqop1qy7d2":"A member misses a deadline for the second time. What is the best response?","1vzkzdk1xzf":"Say nothing and cut the mark at the end","1eum5spedof":"Do the work for them","1g5w9hot9pp":"Talk privately, ask what is stuck, agree a new product and date, note it down","6f6l6zw83z":"Criticize them in the group chat","2g3c6aluk42":"It keeps the person on board and leaves evidence if it happens again.",gfpwezs3vp:Gt,q68sbk24je:Ft,"18dxo7qbhlr":"One whose title you saw in another paper",dz8gvjepdr:Xt,"1c6e4g04aw0":"One you opened, read and cited in the report","1v5bw8pkv2u":"The list promises that readers can retrace your steps.",nifoxf9hgc:Ht,"10aqi6yn8to":"Update the price assumption and rerun the scenarios and gate","1supffihj8k":"Drop the topic and pick another","1vg0xvfh98n":"Keep the plan as if nothing happened",ju8knxkxwx:Qt,k0einezcl:Ut,"1iuuc17pqlz":"Why invite someone to challenge your conclusion before submitting?","1fkdl7qk6oq":"To see gaps while there is time to fix them","17de8o6xgam":"To make the report longer","45j628hkx0":"To share the blame for a low mark",mi50h0ubr2:_t,kt7y7b64yj:Yt,clcvy86bb2:$t,"2313vtsuxbq":"Borrow to build a complete app","189euuyuov3":"Take advance orders from 20 people with a simple form for four weeks",w1y5xplkob:Jt,"1xt5jpenejd":"Rent an office and print cards","22mmecu99d9":"It tests the hardest assumption, who will pay, and can be stopped without pain.","2dq2poakstd":"For which foundation is Estonia usually cited?","235fa9vc2iy":"A very large population",y743s5y2da:Kt,"1aujk7o3boz":"A digital identity shared by all services","22h7hkywxhb":"No need for data laws","7bnbaadonq":"Once everyone can prove who they are online, other services can be built on top.","2x30ihfd4t":"Orders double but trucks and packers cannot keep up. Which kind of feasibility is the problem?","13nacfd4r17":"Financial","1f0rutkajaj":"Market",p108rew0d6:Zt,"1iwnxpo4jop":"Operational","2aeo9961z70":"Customers and tools are not enough; people and trucks must cope.",g4efrsvod6:en,"27uunog6s2b":"Welcome to Digital Economics Project (079780)!","141cpw9mlhv":"The course has 6 chapters over 9 weeks, follows syllabus 079780 and adds lessons on surveys, feasibility, measuring impact, planning, writing the report and the defense. Read the study guide, open the data page, then go to Chapter 1 to meet Vy and her group at the Cloud Creek cooperative. Form your group early, as the project file starts this week. You can ask questions in the Q&A section of each lesson."};export{ie as apbfcoja1n,pt as attogzslq3,st as axm41i1pxo,ye as azzcf679v3,Ot as b5qt6b11jh,Ke as bafk0vmwa9,I as bpi4upky39,Ge as bpuf8zlqym,Rt as bq2evegzvc,le as bq5vtafgef,ke as c00c8jg2j6,Ie as c64ioqgvcn,Re as cawoakqhmk,$t as clcvy86bb2,Se as ctxvwj12iu,l as cujkze59e3,b as cyzqg23pp8,lt as cz2klgfxin,ut as d88dodmbpm,on as default,Nt as dejspyxb3d,Mt as dmxyckxirw,zt as dp7d8e045,S as dqxwvipnsq,Ee as dvkt4k2i28,Xt as dz8gvjepdr,Ce as dzfpy9i6s9,z as dzweliq9hw,bt as eb38lv0whl,Q as ec27ya558r,be as ecq162mog1,De as ef2j7lpnhk,Bt as egw6ev1o41,He as ek914ts6s3,T as ekq0yeneb8,ge as elmryp35yy,qe as eurk8rncea,fe as fho9c7sm1s,tn as fll01fmmxb,t as g3sdsxwpl2,Pe as g3u3cfr0uj,en as g4efrsvod6,K as gfjj1ze1e0,Gt as gfpwezs3vp,Oe as gkn5nrc0bl,we as gnovern3kk,O as gptisxe8mo,Y as gqv9uvcrzt,N as h0683139ep,M as h2ep6dw8s9,nt as h92nvxwwmq,G as havzg75h8r,te as hcnt74nit3,j as hkhw39hkur,ue as hlyty1aj87,at as huv8k1acts,Le as i0kz8rfzb9,_ as i1h7kqa15e,w as i1s14uw6m,m as iew73gy4vy,V as im4wad63lz,he as ixm3lbmfiu,H as iyfpdv0vx2,Wt as j7pzsjqf61,Z as jhu4bhohu8,re as jk3oglhi1f,X as jn2tuxx6ip,Qt as ju8knxkxwx,Ut as k0einezcl,x as kdftozwiik,We as kmupp1tvso,p as ko7gsqgdsf,Yt as kt7y7b64yj,$e as kujwco86s2,At as l029ed2chi,v as l9dvjbcb6f,C as lbfditnqxm,ct as lghmjctnk7,je as lkq8mj2esh,J as lm3cvo0qid,kt as lvlqc1zswb,Pt as m198rtr5ap,vt as m9zh94roqy,E as mghaptd3z4,_t as mi50h0ubr2,Fe as mpc9hyv1o1,Et as n6h821cyqk,Be as na7vwxk13r,D as na8erjd6y4,q as nayvwtbe6u,Ht as nifoxf9hgc,s as nlar72wgt2,u as np0wg56l01,A as nwpcmw8uhu,gt as nx1yfn2wse,oe as o1035wocjd,Ae as o5ho09wnyo,o as okiisgs1uq,ee as ot9ahif6em,W as otjdskaoqu,Zt as p108rew0d6,Me as p22ec2yj5i,ht as p9gmbzlg21,y as pa5gulc23k,F as pehsemwl3n,it as pv1w42r4p8,i as q4amj3926d,Ft as q68sbk24je,me as q727sl8zlm,P as q9chzg8ekq,Ve as qctutjvpem,jt as qdm3nx0pqf,ve as qg9wjbkeg9,R as qjg4mniunv,qt as qp7ktjrpc2,n as qqg0sta3wi,pe as qtumppu7fd,wt as r8g7yrfbom,xt as rhstfeig0r,a as rj3n5g69qm,ft as rrchwbseoc,Qe as rtdd0ahxf7,c as rv74jgirmd,d as sllpoi1c33,rt as swz73o4zng,mt as tfpyyf37tx,h as tr4e7pfee3,nn as u7b3hmdyga,L as u97olebg7z,Ne as ucajuosd1u,se as ukclylhzvk,f as ukjzalz256,dt as uw153y0cni,Ye as v4rfmp84qj,ce as v4sh6hpl2w,xe as vecwgyhkme,B as vhg4jmw2ji,r as vm2jhzeby3,yt as vnu161a389,It as vqar42atut,U as vvox7i6ax6,ot as vx92zrk99w,_e as vxzmekpyg,Vt as vyebsdhzt,Jt as w1y5xplkob,Ue as w5dsux6vl3,$ as watnsvf27x,k as x88vh7u4x,Xe as xh0uvk7ypa,tt as xkkmuxw52y,Je as xmk30keajv,Ct as xo9lgwa0q6,e as xva9rsmf4e,g as y2fsqi1iig,Dt as y6lirgqz51,Kt as y743s5y2da,ne as yb4gva4oa7,de as yoia0k875a,Lt as yqimwwn4ek,St as yrcld243is,ae as ys6nscjqq2,et as ytybxh9nlr,ze as yul60svy0z,Ze as yx0qyveo9l,Te as yzdm05s5m9,Tt as z2w52pc7hb};

const e="Week 3 • 15 hours (5h theory, 10h self-study) • CLO1, CLO2, CLO3, CLO4, CLO5",t="Week 5 • 15 hours (5h theory, 10h self-study) • CLO1, CLO3, CLO4, CLO5",a=`> Question for this lesson: **why does Excel happily report an "average gender of 1.6" without any error?**

After this lesson you can identify the scale of a variable, know which calculations make sense and set up a proper data table *(CLO1, CLO3)*.

## 1. Why scales matter

Software sees only numbers and does not understand what they mean. If you code Male as 1 and Female as 2, Excel will gladly compute an average of 1.6. That figure is meaningless, because 1 and 2 are only labels. The **measurement scale** tells you which calculations are allowed.

## 2. Four scales, from simple to complete

| Scale | Ordered? | Equal intervals? | Absolute zero? | Examples |
| :--- | :---: | :---: | :---: | :--- |
| Nominal | No | No | No | Gender, province, payment method |
| Ordinal | Yes | No | No | Membership tier, satisfaction level |
| Interval | Yes | Yes | No | Temperature in °C, calendar year |
| Ratio | Yes | Yes | Yes | Revenue, age, number of orders |

The first two scales are for **qualitative data**, the last two for **quantitative data**.

### Three questions to identify the scale

1. Can the values be ranked from lower to higher? If not, it is nominal.
2. Is the distance between neighbouring levels equal? If you are not sure, it is ordinal.
3. Does 0 mean "none at all"? If yes, it is ratio; if no, it is interval.

A quick test for the ratio scale: does "twice as much" make sense? Revenue of 200 million is twice 100 million, so revenue is a ratio scale. 30°C is not "twice as hot" as 15°C, so temperature is an interval scale.

## 3. The scale decides the calculation

| Calculation | Nominal | Ordinal | Interval | Ratio |
| :--- | :---: | :---: | :---: | :---: |
| Count, percentage, mode | Yes | Yes | Yes | Yes |
| Median | No | Yes | Yes | Yes |
| Mean, standard deviation | No | With care | Yes | Yes |
| "How many times" comparison, coefficient of variation | No | No | No | Yes |

> [!NOTE] The 5-point Likert scale
> A single Likert question ("Strongly disagree" to "Strongly agree") is an ordinal scale. In practice, many studies still average **several questions combined** and treat the result as an interval scale. You may do this, but say so clearly in your report.

## 4. Coding and entering data

**Coding** means assigning numbers to answers so that the computer can process them. Draw up a **codebook** before you enter the first row of data.

> [!EXAMPLE] Example 1: A codebook for a customer survey
> The questionnaire has four questions: gender, membership tier, satisfaction and monthly spending.
> **Variable Gender:** 1 is Male, 2 is Female, 3 is Other. Nominal scale, only counts and percentages are allowed.
> **Variable Tier:** 1 is Bronze, 2 is Silver, 3 is Gold. Ordinal scale, the median can be used.
> **Variable Satisfaction:** from 1 (very dissatisfied) to 5 (very satisfied). Ordinal scale.
> **Variable Spending:** enter the actual number in million VND, e.g. 1.25. Ratio scale, all calculations are allowed.
> **Blank cells:** the common convention is to leave them empty or use code 99, and to declare 99 as "missing data" in SPSS.

### Four rules for a clean data table

- Each row is an observation, each column is a variable, and the first row holds the variable names.
- Keep variable names short, without accents or spaces: \`Spending\`, \`Satisfaction\`.
- Use only one unit per column. Do not mix "1.2 million" with "1200000".
- Do not merge cells, and do not insert total rows inside the data.

> [!EXAMPLE] Example 2: One missing-data code ruins the whole report
> Five customers rate their satisfaction: 4, 5, 4, 3 and one left it blank, entered as 99.
> **If you forget to declare code 99:** the mean is $(4 + 5 + 4 + 3 + 99)/5 = 23$. This is absurd, because the scale goes up to only 5 points.
> **If you exclude the missing cell:** the mean is $(4 + 5 + 4 + 3)/4 = 4.0$.
> **How to prevent it:** after entering data, always check the smallest and largest value of each column with \`=MIN()\` and \`=MAX()\`. A maximum of 99 in a 5-point column will stand out at once.

> [!WARNING] Common exam mistakes
> **Choosing "quantitative" whenever you see digits.** Order codes, phone numbers and postcodes are only labels, so they are nominal.
> **Confusing interval with ratio.** Try the "twice as much" test and check what 0 means.
> **Averaging nominal data.** The software gives no error, so you must check it yourself.

## End-of-chapter self-check

Identify the scale of: (a) the star rating of a product, (b) delivery time in minutes, (c) the name of the shipping company, (d) the year a company was founded.

*Answer: (a) ordinal; (b) ratio; (c) nominal; (d) interval, because year 0 does not mean "no time".*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chapter 1 on sampling and data.`,n="The RATIO scale — quantitative data.",s='Which scale does the variable "Customer satisfaction level" belong to, with the levels Very dissatisfied, Dissatisfied, Neutral, Satisfied, Very satisfied?',o="Ratio scale",i="The satisfaction levels have a clear order, but the distances between levels are not necessarily equal → Ordinal.",r="Which scale does a business tax code or a Shopee order code (e.g. 26120045) belong to?",h="Although written in digits, it only identifies the subject and cannot meaningfully be added or subtracted → Nominal.",l="A survey of 200 students out of 15,000 at a university finds average spending of 3.5 million/month. The figure 3.5 million is:",c="A population parameter (Parameter — $\\mu$)",u="Descriptive statistics",d='In a survey table, the "Satisfaction" column uses a scale from 1 to 5, and blank cells are entered as 99. When you average it with `=AVERAGE()`, the result is 23. What should you do first?',m="Treat code 99 as missing data, exclude it and calculate again",p="Change the variable to a ratio scale",f="Leave it, because Excel shows no error",g='The sales team codes purchase channels: 1 is Shopee, 2 is TikTok Shop, 3 is the website. A report says "the average purchase channel is 1.8". What is the correct way to summarise this variable?',y="Calculate the percentage of customers in each channel and name the most common one",v="Choose primary or secondary data sources, and design survey questions that do not lead.",$="Stratified: strata are uniform inside, and you sample from EVERY stratum. Cluster: clusters are diverse inside, and you randomly choose A FEW clusters and survey them completely.",b="When the subjects are rare or hard to reach (earlier participants introduce the next ones).",w="Vague or leading survey questions, untruthful respondents, data entry errors or non-response bias.",k="A timed quiz on recognising data sources and choosing suitable sampling methods.",x="What type of data is an audited financial statement downloaded from the Ho Chi Minh Stock Exchange (HOSE) website?",T="Experimental data",S="Snowball sampling",q="A student posts a Google Form link in a Facebook group of friends and collects the first 150 answers. This method is:",A="Convenience sampling (non-probability)",C="Choosing whoever is easiest to reach is convenience sampling (non-probability).",z="600 people",I='Which design error is in the survey question "Do you agree that our product is far superior to the competition?"',N="Which chart shows the relationship between Marketing Cost ($X$) and Sales ($Y$)?",E="A box-and-whisker plot (boxplot).",_="A line chart, designed for time series.",O="What do all the relative frequencies ($f_i / n$) in a frequency table always add up to?",j="Always 1 (or $100\\%$).",D="Format / presentation",W="Radar chart",H="Bar chart",L="A histogram has touching bars that directly show the distribution of a grouped quantitative variable.",V="Stacked bar chart",R="A scatter plot shows each pair of values $(X_i, Y_i)$, revealing a positive or negative correlation.",P="In a sample of $n = 50$ stores, the lowest revenue is 100 million and the highest 350 million. If you form $k = 5$ equal classes, the class width $h$ is:",M="25 million",B="50 million",F="$h = (350 - 100) / 5 = 50$ million.",Q="Relative frequency $= (44 / 200) \\times 100\\% = 22\\%$.",G="Line chart",Y="Bar chart",U="The store fell 3% after adding the two figures",X="Calculate and choose the right measure to represent your data, with two examples from online selling.",Z=`> Question for this lesson: **when your boss asks "how many orders does the shop get on a normal day?", which number do you give?**

After this lesson you can calculate the mean, median and mode, and choose the right measure for each type of data *(CLO1, CLO4)*.

## 1. The mean

The **mean** is the sum of the values divided by the number of observations. Picture it as the balance point of a lever: each value is a weight, and every weight can pull this point towards itself.

$$\\bar{x} = \\frac{\\sum_{i=1}^{n} x_i}{n}$$

The symbol $\\bar{x}$ is for a **sample**, while $\\mu$ is for the **population**. The two are calculated the same way but mean different things: in Chapter 5 you will use $\\bar{x}$ to estimate $\\mu$.

The strength of the mean is that it uses all the data. That is also its weakness: a single value that is too large or too small (an **outlier**) is enough to pull it away from the usual level.

### When observations are not equally important

If the groups differ in size, use the **weighted mean**, where $w_i$ is the weight of group $i$:

$$\\bar{x}_w = \\frac{\\sum w_i x_i}{\\sum w_i}$$

> [!EXAMPLE] Example 1: Average order value across three sales channels
> Platform A has 500 orders, averaging 180 thousand VND each. Platform B has 300 orders, averaging 150 thousand VND. The website has 200 orders, averaging 320 thousand VND.
> **The wrong way:** take $(180 + 150 + 320)/3 \\approx 216.7$ thousand VND. This treats the three channels as having the same number of orders.
> **Step 1, total revenue:** $500 \\times 180 + 300 \\times 150 + 200 \\times 320 = 199\\,000$ thousand VND.
> **Step 2, divide by the total number of orders:** $\\bar{x}_w = 199\\,000 / 1\\,000 = 199$ thousand VND.
> **Conclusion:** the wrong way inflates the order value by almost 9%, because the channel with the highest order value has the fewest orders.

## 2. The median

The **median** is the middle value after sorting the data from smallest to largest: half of the observations lie below it and half above.

1. Sort the data in ascending order. This is the step most often forgotten.
2. If $n$ is odd, the median is the value at position $(n+1)/2$.
3. If $n$ is even, the median is the mean of the two middle values.

The median cares only about **order**, not about how large the largest value is. It is therefore little affected by outliers, and suits income, house prices or order values.

## 3. The mode

The **mode** is the value that appears most often. It is the only one of the three measures that works for nominal data, e.g. "the most frequently chosen payment method". A dataset can have one mode, several modes or none.

> [!EXAMPLE] Example 2: One mega-sale day changes the answer
> A shop's orders over 10 days: 42, 45, 45, 48, 50, 52, 55, 58, 60, 145. The last day was a mega-sale.
> **Mean:** the total is 600 orders, so $\\bar{x} = 600/10 = 60$ orders.
> **Median:** $n = 10$ is even, so take the two values at positions 5 and 6: $Me = (50 + 52)/2 = 51$ orders.
> **Mode:** 45 orders, appearing 2 times.
> **Without the mega-sale day:** the mean is $455/9 \\approx 50.6$ orders, and the median is 50 orders.
> **Conclusion:** a single day pushes the mean up by more than 9 orders, while the median moves by only 1. Answering "about 51 orders" describes a normal day better than "60 orders", because on 8 of the 10 days the shop sold fewer than 60 orders.

## 4. Comparing mean and median to guess the shape of the data

| Usual relationship | Shape of the distribution | Common examples |
| :--- | :--- | :--- |
| Mean greater than median | Skewed right, long tail towards large values | Income, order value |
| Mean close to median | Nearly symmetric | Measurement errors, packaging weight |
| Mean less than median | Skewed left, long tail towards small values | Scores on an easy exam |

This is a quick clue, not an absolute rule. To be sure, draw the histogram you learned in Chapter 3.

## 5. Which measure should you choose?

| Situation | Use | Excel function |
| :--- | :--- | :--- |
| Numerical data, nearly symmetric, no outliers | Mean | \`=AVERAGE(A2:A11)\` |
| Numerical data, skewed or with outliers | Median | \`=MEDIAN(A2:A11)\` |
| Nominal data | Mode | Count with a \`PivotTable\` |
| Groups of different sizes | Weighted mean | \`=SUMPRODUCT(x,w)/SUM(w)\` |

> [!NOTE] Separators in Excel
> Computers with Vietnamese regional settings usually separate arguments with semicolons, while US settings use commas. If a formula returns an error, check this first.

> [!TIP] Vietnam in focus: reading the "average income" figure
> In 2025, average income per person in Vietnam was 6.0 million VND a month. In the same year, the top 20% earned 11.8 million VND and the bottom 20% earned 2.1 million VND, a 5.6-fold gap.
> So the figure of 6.0 million does not tell you how much a person "in the middle" earns. For that you need the median.
> Source: [National Statistics Office, Results of the 2025 Household Living Standards Survey (in Vietnamese)](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).

> [!WARNING] Common exam mistakes
> **Finding the median without sorting the data.** Exam questions often give the numbers out of order on purpose.
> **Taking the mean of means** when the groups differ in size. Use weights as in Example 1.
> **Confusing the mode with its frequency.** In Example 2 the mode is 45 orders, not "2 times".

## Check yourself before the next lesson

The waiting times (minutes) of 5 customers are 7, 3, 25, 4, 6. Find the mean and the median, then say which number better describes a typical customer's experience.

*Answer: sorted, the data are 3, 4, 6, 7, 25. The mean is 9 minutes and the median is 6 minutes. The median fits better, because 4 of the 5 customers waited less than 9 minutes.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), the chapter on descriptive statistics.`,J="Use the MEDIAN, because the mean is pulled strongly by outliers.",K="When do you need the coefficient of variation ($CV = \\frac{s}{\\bar{x}} \\times 100\\%$) instead of the standard deviation $s$?",ee="If a distribution is skewed RIGHT (a long tail towards large values), how do the mean and median compare?",te="$\\text{Mean} > \\text{Median}$ (the mean is pulled towards the long right tail).",ae="$z = \\frac{x - \\bar{x}}{s}$ — how many standard deviations the value $x$ lies from the mean.",ne="30 million VND",se="Stock A has a mean return of 10% and a standard deviation of 2%. Stock B has a mean return of 20% and a standard deviation of 3%. Judging by the coefficient of variation, which statement is correct?",oe="A has lower relative risk, because its standard deviation is smaller",ie="B has lower relative risk, because its coefficient of variation is 15% against 20%",re="The suffix .S (Sample) divides by n − 1 and is for samples. The suffix .P (Population) divides by N and is for populations. VAR.S returns the variance.",he="Total revenue is 800 × 200 + 200 × 400 = 240,000 thousand VND; dividing by 1,000 orders gives 240 thousand VND. The answer 300 comes from averaging the two means and ignoring the number of orders.",le="52 minutes is 2 standard deviations above the mean. About 5% lies outside 2 standard deviations, split equally between the two sides, so only about 2.5% of orders are late.",ce="What are the critical values $z_{\\alpha/2}$ for 90%, 95% and 99% confidence?",ue="When the population standard deviation $\\sigma$ is NOT known (especially with a small sample, $n < 30$), using $df = n - 1$ degrees of freedom.",de="If you raise the confidence level from 95% to 99% (same sample size $n$), does the interval get wider or narrower?",me="What is the confidence interval formula for a population proportion $p$?",pe="When calculating the minimum sample size $n$ for a proportion without a pilot survey, what value do we use for $\\hat{p}$?",fe=`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

Task (contributes to CLO1, CLO3, CLO4, CLO5):
Use the business dataset from Assignment 1 (or a sample dataset with $n \\ge 30$ on order values / customer satisfaction):
1. Calculate the full set of descriptive statistics in Excel (\`AVERAGE\`, \`MEDIAN\`, \`STDEV.S\`, \`CV\`).
2. Build a 95% confidence interval for the population mean $\\mu$ and for 1 population proportion $p$ (e.g. the share of satisfied customers, $\\ge 4/5$).
3. Set up and carry out 1 one-sample hypothesis test (state $H_0, H_1$, choose the significance level $\\alpha = 5\\%$, calculate the test statistic / p-value and draw a managerial conclusion for the business).

---
📋 ASSIGNMENT RUBRIC (RUB002 — from Syllabus 075456):
• Format / presentation (5% — 0.5 points): Clear, logical, well organised.
• Content (95% — 9.5 points): Meets 100% of the marking scheme (correct method, accurate Excel/SPSS calculations, clear business interpretation).`,ge="78.4 thousand VND",ye="Stay the same",ve="To cut the margin of error for a mean to 1/3 of its original size (same $\\sigma$ and confidence level), the sample size $n$ must increase by a factor of:",nt="9",$e="Change it, because a sample of 400 is large",be="There is not enough evidence to change it, because the confidence interval includes values below 50%",we=`> Question for this lesson: **a carrier promises 30 minutes; you time 36 orders and get a mean of 32 minutes. Did they really break the promise, or did you just draw an unlucky sample?**

After this lesson you can set up the right pair of hypotheses, tell the two types of error apart and interpret a p-value correctly *(CLO1, CLO5)*.

## 1. A test is like a trial

In a trial, the defendant is presumed innocent until there is enough evidence. Hypothesis testing uses exactly this way of thinking.

| Trial | Statistical test |
| :--- | :--- |
| Default: the defendant is innocent | Null hypothesis $H_0$ |
| What the prosecution wants to prove | Alternative hypothesis $H_1$ |
| Evidence | Sample data |
| Level of evidence required | Significance level $\\alpha$ |
| "Guilty" or "not enough evidence to convict" | "Reject $H_0$" or "fail to reject $H_0$" |

The court does not declare "the defendant is completely innocent", only "there is not enough evidence". In the same way, we **never write "accept** $H_0$ **" or "it is proved that** $H_0$ **is true"**.

## 2. Setting up the hypotheses

Three rules:

1. Hypotheses are about **population parameters** ($\\mu$, $p$), not about $\\bar{x}$ or $\\hat{p}$.
2. The equals sign always belongs to $H_0$.
3. What you want to prove goes in $H_1$.

| Key words in the question | $H_1$ | Type of test |
| :--- | :--- | :--- |
| "different", "changed", "not equal" | $\\mu \\ne \\mu_0$ | Two-tailed |
| "greater", "increased", "exceeds", "longer" | $\\mu > \\mu_0$ | Right-tailed |
| "less", "decreased", "falls short" | $\\mu < \\mu_0$ | Left-tailed |

> [!EXAMPLE] Example 1: Three questions, three pairs of hypotheses
> **A coffee pack is labelled 500 grams, and you suspect the packing machine is off:** $H_0: \\mu = 500$; $H_1: \\mu \\ne 500$. A deviation either way is harmful, so use two tails.
> **A carrier promises a mean of no more than 30 minutes, and customers suspect it is slower:** $H_0: \\mu \\le 30$; $H_1: \\mu > 30$.
> **The old conversion rate is 2%, and you want to know whether the new page is better:** $H_0: p \\le 0.02$; $H_1: p > 0.02$.
> **In common:** the direction of $H_1$ must be decided **before** looking at the data.

## 3. Two types of error

| | $H_0$ is actually true | $H_0$ is actually false |
| :--- | :--- | :--- |
| Reject $H_0$ | **Type I error** (false alarm), probability $\\alpha$ | Correct, probability $1 - \\beta$, called the power of the test |
| Fail to reject $H_0$ | Correct | **Type II error** (a miss), probability $\\beta$ |

Lowering $\\alpha$ raises $\\beta$ if the sample size stays the same. To reduce both, you must increase the sample size.

How to choose $\\alpha$ depends on which error costs more. The usual level is 5%. If a wrong rejection means replacing a whole production line at a cost of billions of VND, consider 1%.

## 4. What is a p-value?

The **p-value** is the probability of getting data at least as "far off" as your sample, **if** $H_0$ **is true**. The smaller the p-value, the harder it is to explain the data by $H_0$.

- p-value not greater than $\\alpha$: reject $H_0$.
- p-value greater than $\\alpha$: fail to reject $H_0$.

The p-value is **not** the probability that $H_0$ is true, nor does it measure how important the result is. With a very large sample, a difference of 0.1 minutes can be "statistically significant" although no customer would notice.

> [!TIP] Vietnam in focus: using published figures as a benchmark
> DataReportal estimates that in October 2025, 84.2% of Vietnam's population used the Internet. If you survey one locality and want to know whether its rate differs from the whole country, set $H_0: p = 0.842$ and $H_1: p \\ne 0.842$.
> The benchmark comes from a published source, not from your own sample. You also need to check that both sides define "Internet user" in the same way.
> Source: [DataReportal, Digital 2026: Vietnam](https://datareportal.com/reports/digital-2026-vietnam).

## 5. Honesty in testing

If you try 20 hypotheses at the 5% level, you will typically find about one "significant" result by pure chance. Reporting only that result and hiding the other 19 is called **p-hacking**. The right way: write the hypotheses before collecting data and report every test you ran.

## Check yourself before the next lesson

A business concludes that "the new website increases sales" and spends 500 million VND to roll it out, but in fact the new site is no better. Which type of error is this?

*Answer: a Type I error. The hypothesis H0 (the new site is no better) is true, but it was rejected.*`,ke="Does the equals sign ($=$) always belong to hypothesis $H_0$ or $H_1$?",xe="What is the decision rule based on the p-value?",Te="Rejecting $H_0$ when $H_0$ is actually TRUE (a false alarm / false positive).",Se="In a one-sample proportion test, does the denominator of $Z$ use $\\hat{p}$ or $p_0$?",qe="The alternative hypothesis $H_1$",Ae="What does a p-value of 0.03 mean?",Ce="If $H_0$ is true, the probability of data at least as far off as this sample is 3%",ze="The probability that $H_1$ is true is 97%",Ie="The old website has a mean viewing time of 120 seconds. The new site is measured on 64 visits: mean 126 seconds, standard deviation 32 seconds. What does a right-tailed test at the 5% level (critical value 1.645) conclude?",Ne="$z = 6$, conclude that viewing time has increased",Ee="$z = 1.5$, not enough evidence that viewing time has increased",_e="The standard error is 32/8 = 4 seconds, so z = 6/4 = 1.5, less than 1.645. The answer 0.19 comes from forgetting to divide by the square root of n.",Oe="$z = -1.64$, not enough evidence",je="$z = -2.0$, enough evidence that the on-time rate is below 90%",De="The standard error uses the hypothesised value: the square root of 0.9 × 0.1/100 is 0.03. So z = −0.06/0.03 = −2.0. The answer −1.64 comes from wrongly using the sample proportion in the denominator.",We="Nominal",He="Ratio",Le="Ordinal",Ve="3 classes",Re="[C4] A dataset has mean $\\bar{x} = 50$ and standard deviation $s = 10$. The coefficient of variation $CV$ is:",Pe="[C5] To estimate a population mean from a sample of $n = 25$ ($\\sigma$ unknown, normal population), which distribution do we use?",Me="The Student-$t$ distribution with $df = 25$",Be="The Student-$t$ distribution with $df = 24$",Fe="A small sample with $\\sigma$ unknown requires the $t$ distribution with $df = n - 1 = 24$ degrees of freedom.",Qe="Reject $H_0$ at the 5% significance level",Ge="Because $\\text{p-value} = 0.018 \\le \\alpha = 0.05$, we reject $H_0$.",Ye="[C6] If a new drug actually has NO effect ($H_0$ is true) but the research team rejects $H_0$ (claiming the drug works), they have made:",Ue="A Type I error ($\\alpha$)",Xe="[C6] To test whether the mean weight of a coffee pack is DIFFERENT from 500g, the correct pair of hypotheses is:",Ze='Hypotheses are always about the population parameter $\\mu$, the "=" sign belongs to $H_0$, and the key word "different" means a two-tailed test ($\\ne$).',Je="[C3] A shop's number of orders rose from 1,000 to 1,331 over three years. The average annual growth rate is:",Ke="[C3] A website's conversion rate rises from 2.0% to 2.5%. Which statement is correct?",et="It rose 5% relative to the old level",tt="It rose 0.5 percentage points, equivalent to 25% relative to the old level",at="[C2] You realise that 8 questionnaires in the sample were filled in by a teammate. The right way to handle this is to:",st={"2eaeaxln4qj":"A 6-week path (100 hours), the open textbooks OpenStax Business Statistics 2e / OpenIntro, and the 20–20–60 grading policy.","17funwjybqa":"Week 1 • 15 hours (5h theory, 10h self-study) • CLO1, CLO3, CLO5","1oqxyob82uo":"Week 2 • 15 hours (5h theory, 10h self-study) • CLO1, CLO3, CLO5",rkqvp4i95j:e,"2fe9gmdy3o6":"Week 4 • 15 hours (5h theory, 10h self-study) • CLO1, CLO3, CLO4, CLO5",krmmdi2lb8:t,"2c62i7za5hg":"Week 6 • 25 hours (5h theory, 20h self-study) • CLO1, CLO2, CLO3, CLO4, CLO5","84qhz8qx2n":"Welcome to the free open course: Business Statistics (075456) — v2.2 standard","1ba5al15hcn":`This course follows the VNEconomics LMS v2.2 standard (2 credits • 6 chapters • Syllabus 075456), with 6 Crash Course Statistics videos on YouTube, worked examples & Excel/SPSS functions, the open textbooks OpenStax Business Statistics 2e & OpenIntro, 36 flashcards, 7 timed quizzes, 2 assignments graded with rubric RUB002 and 1 written practice exam.
• To earn the certificate of completion (PDF + QR): finish at least 80% of the activities and reach a final grade of ≥ 4.0/10.`,"15sb8593hsl":"How to study for 100 hours by combining theory, Excel/SPSS functions and timed quizzes.","13f5xbz2pq5":`## 1. Overview of Business Statistics (Course code: 075456 — 2 credits)
- The 6 chapters move from population/sample & the 4 measurement scales, through data collection & sampling, summarising with charts, descriptive statistics (Mean, Median, SD, CV) and confidence intervals, to hypothesis testing.
- **Textbooks listed in the syllabus**: Dinh Phi Ho & Vo Thi Lan (2018), Applied Statistics in Business (in Vietnamese); Anderson, Sweeney & Williams (translated by Hoang Trong, 2021), Statistics for Business and Economics; Levine et al. (2021), Statistics for Managers using Microsoft Excel.
- **International open resources used for cross-checking**: OpenStax Introductory Business Statistics 2e (CC-BY 4.0) and OpenIntro Statistics.

## 2. The 4-step self-study loop in every chapter
- **Step 1**: Watch the Crash Course Statistics video at the start of the chapter and read the lecture carefully, with its hand-worked examples & Excel functions.
- **Step 2**: Go through all 6 flashcards to memorise the formulas & tell quickly when to use Z or t.
- **Step 3**: Enter the timed exam room and take the end-of-chapter quiz (graded instantly; wrong answers go to your mistake notebook).
- **Step 4**: Complete the 2 hands-on business data assignments using rubric RUB002.

## 3. Grading policy & certificate
- **Progress (*completing the materials*)**: 20% | Practical assignments: 20% | Quizzes & final review: 60%.
- Reach ≥ 80% progress and a final grade of ≥ 4.0/10 to receive the certificate of completion (PDF + QR verification).`,"11mhq34dku2":"A free and legal university-level business statistics textbook from the US, with Excel guidance.","1fvlfqyljha":"[OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e) (open licence CC-BY 4.0) covers all 6 chapters of course 075456: Sampling & Data, Descriptive Statistics, Confidence Intervals and Hypothesis Testing with One Sample.","2dr8h7907em":"An open book with real data sets for practising statistical analysis in Excel, SPSS or jamovi.","22bdgy9srvi":"OpenIntro Statistics offers practical business examples, exercises with answers and free CSV data sets for practising descriptive and inferential statistics.","259lq40w2lt":"See how statistics turns data into decisions, and tell the basic concepts apart.","1uu63huwv5h":`> Question for this lesson: **a shop has 50,000 customers but can only survey 400. Dare we draw a conclusion about all 50,000?**

After this lesson you can tell apart population, sample, observation, variable, parameter and statistic, and say whether a problem belongs to descriptive or inferential statistics *(CLO1, CLO5)*.

## 1. How a statistical study works

**Statistics** is the science of collecting, organising, presenting and analysing data in order to draw conclusions. A statistical study in business usually goes through five steps:

1. **Define the question.** For example: "Do new customers come back for a second purchase within 30 days?"
2. **Collect data** from the sales system, a survey or existing sources (Chapter 2).
3. **Summarise and present** with tables, charts and representative figures (Chapters 3 and 4).
4. **Generalise** from the sample to the population by estimation and testing (Chapters 5 and 6).
5. **Conclude and recommend** for the decision-maker.

Step 1 determines the other four. If the question is vague, you will collect a lot of data and answer nothing.

## 2. Five concepts you must tell apart

| Concept | Meaning | In the example of the shop with 50,000 customers |
| :--- | :--- | :--- |
| Population | All the subjects to be studied | 50,000 customers |
| Sample | A part chosen from the population | 400 customers surveyed |
| Observation | The data of one subject, usually one row in the table | One customer's answers |
| Variable | A recorded characteristic, usually one column | Age, spending, satisfaction |
| Value | The specific result of a variable for one observation | Age 21, spending 1.2 million VND |

An easy way to remember: open the Excel sheet, and **each row is an observation, each column is a variable**.

### Parameters and statistics

A figure calculated from the population is a **parameter**. A figure calculated from the sample is a **statistic**. We usually do not know the parameter, so we use the statistic to estimate it.

| Characteristic | Population parameter | Sample statistic |
| :--- | :--- | :--- |
| Size | $N$ | $n$ |
| Mean | $\\mu$ | $\\bar{x}$ |
| Standard deviation | $\\sigma$ | $s$ |
| Proportion | $p$ | $\\hat{p}$ |

A parameter is a fixed number. A statistic changes with the sample: ask 400 other people and you get a slightly different result. The size of that change is measured by the sampling error, which you will calculate in Chapter 5.

> [!EXAMPLE] Example 1: Naming each figure correctly
> A shop has 50,000 customers on its list. Customer service picks 400 people at random to ask, and 300 say they will buy again. The average spending of these 400 people is 1.2 million VND per month.
> **Population:** 50,000 customers, so $N = 50\\,000$.
> **Sample:** 400 customers, so $n = 400$.
> **Statistics:** $\\hat{p} = 300/400 = 0.75$ and $\\bar{x} = 1.2$ million VND.
> **Parameters:** the true repurchase rate $p$ and the true average spending $\\mu$ of the 50,000 customers. Both are still unknown.
> **Conclusion:** "75% of the shop's customers will buy again" is not accurate. The correct statement is "75% of the customers **surveyed** say they will buy again", and Chapter 5 is needed to infer about all customers.

## 3. Three groups of analysis tools

- **Presenting data:** frequency tables and charts, which let you see the shape of the data.
- **Descriptive statistics**: summary figures such as the mean, median and standard deviation. The conclusions apply only to the data at hand.
- **Inferential statistics**: use a sample to estimate or test something about the population. The conclusions always come with a degree of uncertainty.

A quick way to recognise it: if the conclusion is about **people who were not asked**, it is inferential statistics.

> [!TIP] Vietnam in focus: a sample of nearly 47,000 households speaks for the whole country
> The 2025 Household Living Standards Survey by the National Statistics Office collected information from 46,995 households, then reported that average income per person nationwide was 6.0 million VND per month.
> The households surveyed are the **sample**, all households in the country are the **population**, and 6.0 million VND is an estimate from the sample.
> Source: [National Statistics Office, Results of the 2025 Household Living Standards Survey (in Vietnamese)](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).

## 4. Being honest with figures

Statistics can be used to mislead. Three minimum rules in this course:

- State where the figures come from, which year, and how many people were in the sample.
- Do not remove data just because it makes the result look "bad".
- Cite the source in full when you use someone else's figures or images.

## Check yourself before the next lesson

A school has 15,000 students. You ask 200 of them and find that the average self-study time is 2.5 hours per day. Is 2.5 a parameter or a statistic?

*Answer: a statistic, because it is calculated from the 200 people asked, not from all 15,000 students.*`,"2c4gevtovwk":"Recognise the scale of each variable, choose suitable calculations and enter data properly in Excel or SPSS.",zhdyiuqnd:a,"1y08dif96la":"6 quick cards on parameter vs statistic, descriptive vs inferential and the 4 NOIR scales.","18ontapz3my":"How does a population parameter differ from a sample statistic?","217t3pcpnkz":"A parameter is measured on the whole POPULATION ($\\mu, \\sigma, p$); a statistic is measured on the SAMPLE drawn from it ($\\bar{x}, s, \\hat{p}$).","1lt7sep55qm":"What are the 4 levels of measurement from lowest to highest (the NOIR rule)?","3h9llny05l":"Nominal → Ordinal → Interval → Ratio.","14nmnylam5d":"What is the key difference between the interval and ratio scales?","2bz3ab8p07j":'The ratio scale has an ABSOLUTE ZERO (0 means none at all, so "twice as much" makes sense); the interval scale does not.',"1hamdijuy8a":"Which scale do sales revenue (million VND) and number of orders belong to?",r908sh7cme:n,"1g9nlbzsg0k":"How do qualitative and quantitative data differ?","2175hnmsd6w":"Qualitative (Nominal, Ordinal): describes attributes or groups. Quantitative (Interval, Ratio): measured in numbers that can meaningfully be calculated with.","1zrnb04n77h":"How do descriptive and inferential statistics differ?","17srv771osm":"Descriptive: summarises the features of the data you have. Inferential: uses a sample to estimate and test claims about the whole population.","1iywnfxg95m":"A timed quiz on CLO1 & CLO3 covering population/sample and the 4 types of scale.",hsd6531ew5:s,"1vb2virq5q3":"Ordinal scale",vb1zn5q6hf:o,"2j120q4mms":"Nominal scale","28ldxpxieyu":"Interval scale",qq3grrfhjr:i,"11s0eggceq1":'Which scale does the variable "Monthly store revenue (million VND)" belong to?',"87t0vwmei0":"Revenue has an absolute zero (0 VND means nothing was sold) and 200 million is twice 100 million → Ratio.",ictthnvk4y:r,"22mx4lvx4l0":"A continuous quantitative variable",nc0dqtu9rb:h,ut2xklt7ml:l,"1pokzp95z3x":"A sampling error","230v75fk7mg":"A statistic (Statistic — $\\bar{x}$)",fdb2duh24a:c,"1aodub7q2ij":"The population size ($N$)","1kslqnoi2z7":"It is calculated from a sample of $n = 200$ students, so it is a statistic ($\\bar{x}$).","26d64fxnx6i":"Using a survey of 300 customers to predict the satisfaction rate of all 50,000 customers belongs to which field?","1kpc18c2uqv":"Coding nominal variables","1q4rst64tdp":"Statistical grouping","21ylvke4e9l":"Inferential statistics",orbwpzub6d:u,"19usw15d03a":"Generalising from a sample to the population is the job of inferential statistics.","1jf7ad4faoh":"Which scale does temperature in degrees Celsius (°C) belong to?","1k6424v6on4":'0°C does not mean "no temperature" (there is no absolute zero), so Celsius is an interval scale.',qv1ga6kda7:d,"1nj280su2fb":"Divide the result by 5 to return to the original scale",toulf2yycb:m,vlx5ecmry8:p,rbfy6xu82f:f,"7tthgjig16":"The scale goes up to only 5 points, so a mean of 23 signals a coding error. Code 99 is a convention for missing cells and must be excluded before calculating.",rq8phr8fe2:g,"6078oysaim":"Use the median instead of the mean","154y7kaqm01":"Round 1.8 to 2 and conclude that customers usually buy on TikTok Shop","118vvipm7fm":"Calculate the coefficient of variation of the channel variable",e18irxwj3v:y,"1mwt1w0abqp":"Purchase channel is nominal, and the codes are only labels. Only counts, percentages and the mode are suitable. The median needs ordered data, so it does not fit either.",kyv930a4ou:v,"11y97lkxaw3":`> Question for this lesson: **before creating a new Google Form, are you sure the data you need does not already exist?**

After this lesson you can choose suitable data sources and collection methods, write survey questions with little bias, and know the legal limits when collecting personal data *(CLO1, CLO3, CLO5)*.

## 1. Two sources of data

| | Secondary data | Primary data |
| :--- | :--- | :--- |
| What it is | Already exists, created by others or for another purpose | You collect it yourself for your own question |
| Examples | National Statistics Office figures, financial statements, sales data | Surveys, interviews, observation, experiments |
| Strengths | Fast, cheap, often large in scale | Fits the question, you control how it is measured |
| Limits | May be old, defined differently or cover a different scope | Takes time and money, prone to bias |

A working rule: **look for secondary data first, and collect primary data only for what is missing.** When using secondary data, check four things: who published it, in which year, how the variables are defined, and who is in the sample.

## 2. Four ways to collect primary data

- **Questionnaire survey:** suitable when you need large numbers and short answers.
- **Interview:** suitable when you need to understand "why". The numbers are small, so it is hard to generalise.
- **Observation:** record real behaviour, e.g. count how many customers stop in front of a shelf.
- **Experiment:** change one factor and compare two groups. In digital business, the familiar form is the **A/B test**.

People say one thing and do another. If the question is "what **did** customers do", behavioural data is more reliable than survey answers.

## 3. Writing survey questions

> [!EXAMPLE] Example 1: Fixing four faulty questions
> **Leading question:** "Do you agree that our wonderful service is worth the money?" Change it to: "How would you rate the price relative to the quality of the service?", with answers from very poor value to very good value.
> **Double-barrelled question:** "Are you satisfied with the price and the delivery time?" Fix it by splitting it into two questions, one on price and one on delivery time.
> **Vague question:** "Do you often shop online?" Change it to: "In the past 30 days, how many times did you buy something online?"
> **Overlapping answers:** "Age: 18–25, 25–30". A 25-year-old does not know which box to choose. Change it to: 18–24, 25–30.

Before the official launch, ask 5 to 10 people to try it and have them restate each question in their own words. If they understand it differently from you, the question needs fixing.

## 4. Sources of error other than sampling

- **Non-response bias:** people who do not answer often differ from those who do.
- **Social desirability bias:** respondents pick the "nice" answer, e.g. claiming to exercise more than they really do.
- **Data entry errors:** typing an extra 0, or using the wrong unit.

A larger sample **does not cure** these errors. Asking 10,000 people a bad question still gives a wrong result, only wrong with more confidence.

> [!TIP] Vietnam in focus: collecting personal data requires consent
> The Law on Personal Data Protection (No. 91/2025/QH15) took effect on 01/01/2026. Under Article 9, consent must be voluntary, clear and given for each specific purpose. Silence or no response does not count as consent.
> For a student's Google Form, the safe approach is to state the purpose at the top of the form, include a consent box, and **not ask** for names, phone numbers or emails if the study does not need them.
> Source: [Law on Personal Data Protection 2025 (in Vietnamese)](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).

## Check yourself before the next lesson

You want to know whether customers read the product description before buying. Should you run a survey or use behavioural data from the website?

*Answer: behavioural data, such as viewing time and scroll depth. Customers often do not remember exactly, or answer in the way a "careful shopper" would.*`,"13kntbdgmto":"Compare probability and non-probability sampling, and plan a sample survey deliberately.","5vnwkbb85c":`> Question for this lesson: **you send a survey link to a group of friends and get 150 answers. What does the result tell you, and what does it not tell you?**

After this lesson you can choose a suitable sampling method and draw up a sample survey plan *(CLO1, CLO3)*.

## 1. Two groups of methods

**Probability sampling:** every element has a known, greater-than-0 probability of being chosen. This lets us calculate the error and generalise to the population.

**Non-probability sampling:** the choice is based on convenience or judgement. It is fast and cheap, but gives no basis for calculating the sampling error.

## 2. Four probability methods

| Method | How it works | Best used when |
| :--- | :--- | :--- |
| Simple random | Draw lots from a complete list | You have a list and a fairly uniform population |
| Systematic | Pick a random starting point, then take every k-th element | The list is long, or customers arrive continuously |
| Stratified | Divide into strata, sample randomly in **every** stratum | The groups are clearly different |
| Cluster | Divide into clusters, randomly choose **a few** clusters | The population is scattered and travel is expensive |

The step in systematic sampling:

$$k = \\frac{N}{n}$$

### Stratified or cluster?

This is the pair students confuse most. In stratified sampling, people within one stratum are **similar**, and we sample from all strata so that no group is missed. In cluster sampling, each cluster is a **miniature** of the population, so a few clusters are enough.

> [!EXAMPLE] Example 1: Stratifying by customer tier
> A company has 10,000 customers: 2,000 Gold, 3,000 Silver and 5,000 standard. It needs a sample of 200 people, stratified proportionally.
> **Step 1, sampling fraction:** $200 / 10\\,000 = 2\\%$.
> **Step 2, number of people in each stratum:** Gold $2\\,000 \\times 2\\% = 40$; Silver $3\\,000 \\times 2\\% = 60$; standard $5\\,000 \\times 2\\% = 100$.
> **Step 3, check:** $40 + 60 + 100 = 200$, exactly the sample size needed.
> **Why not draw 200 people at random from the whole list:** by chance you might get only 25 Gold customers, although this group brings in much of the revenue. Stratifying removes that risk.

> [!EXAMPLE] Example 2: Systematic sampling from an invoice book
> An auditor needs to check 50 out of 1,000 invoices.
> **Step 1, the step:** $k = 1\\,000 / 50 = 20$.
> **Step 2, the starting point:** choose a random number from 1 to 20 with \`=RANDBETWEEN(1, 20)\`, say 7.
> **Step 3, the list:** invoices number 7, 27, 47, 67, and so on up to 987. That makes 50 invoices.
> **Be careful:** if every 20th invoice belongs to the same large customer, the sample will be biased. Do not use this method for lists with a cycle.

## 3. Four non-probability methods

- **Convenience:** ask whoever is easiest to reach, such as classmates.
- **Judgement:** the researcher picks people considered knowledgeable about the issue.
- **Quota**: set the number for each group in advance, then fill it by convenience.
- **Snowball:** participants introduce the next participants; used for hard-to-reach groups.

Student projects usually use a convenience sample. That is acceptable if you **state the limits**: the result describes the group you asked and does not yet represent the whole market.

## 4. Planning a sample survey

1. **Objective:** what you need to know, and which decision it serves.
2. **Target population:** who, where, and in what period.
3. **Sampling frame:** the actual list to draw from, e.g. the customer list in the sales software.
4. **Method and sample size:** choose from section 2 or 3; the sample size is calculated in Chapter 5.
5. **Tools and people:** the questionnaire, the channel, the person in charge.
6. **Quality control:** pilot test, remind those who have not answered, check the data entered.

Step 3 is often skipped. If the sampling frame contains only customers who once left an email, you have excluded every walk-in customer before you even begin.

> [!WARNING] Common exam mistakes
> **Confusing stratified with cluster sampling.** Look for the key phrase: "choose some people in **each** group" is stratified; "choose a few groups and ask **everyone**" is cluster.
> **Calling quota sampling stratified.** Both divide into groups, but quota sampling does not select at random within the groups.
> **Assuming a large sample is a good sample.** A sample of 5,000 people chosen the wrong way is still biased.

## End-of-chapter self-check

A chain has 50 stores. The research team randomly chooses 5 stores and interviews all the staff there. Which method is this? What if they instead randomly choose 4 employees in each of the 50 stores?

*Answer: the first is cluster sampling. The second is stratified sampling, with each store as a stratum.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), section 1.2 on data and sampling.`,"1fhedmjvoto":"6 cards on primary vs secondary data and 4 probability techniques vs non-probability ones.","1ufulgy20ft":"How do primary and secondary data differ?","2ezr6xoyzpn":"Primary: newly collected for the current goal (survey, A/B test). Secondary: data that already exists (GSO, financial statements, CRM).","205ciprfh3w":"How does stratified sampling differ from cluster sampling?",n1v7iwb784:$,"1ehqk2kowmh":"In systematic sampling, how is the step $k$ calculated?","13clh6xqcvo":"$k = N / n$ (population size divided by sample size), with a random first element from 1 to $k$.","12jnxytvqzh":"When should you use snowball sampling?",vu1y5b2wd3:b,"2cxbu7bp8fz":"Why is only PROBABILITY sampling valid for confidence intervals & standard inferential tests?","28blrob94l4":"Because every element has a known, non-zero probability of being chosen, so the sampling error can be calculated objectively.","13o4ctpsf1g":"What does non-sampling error include?",pw4z2vqpp7:w,gju8i35lz1:k,yk22num7a2:x,"1040efl5ccw":"Secondary data","2cr3gqv9wso":"Primary data","28ty8900h61":"In-depth interview data",qs0t0f7e7r:T,"2dbtgyzb80v":"The company had already published the data, so it is secondary data.","1c4c6did45w":"A researcher divides all students into 4 cohorts (Year 1, 2, 3, 4), then randomly selects 50 students in EACH cohort. Which sampling method is this?","1cv5wbufr5b":"Convenience sampling","1zqwxc5swcu":"Stratified sampling","12l9i42b4xx":"Cluster sampling",rl7axhv7f0:S,"1mu5bj71azn":"Dividing the population into strata (years of study) and drawing a random sample in ALL strata is stratified sampling.","10hs9auouhb":"From a list of 1,000 invoices, an accountant randomly picks invoice number 7, then takes invoices 27, 47, 67,... to check. This technique is:","2e5e60l62bf":"Stratified sampling","1808ilrbeyf":"Judgement sampling","29u8kfjlxwz":"Systematic sampling","1ohk99jmmwa":"Quota sampling","5nshh6gk0z":"Taking elements at a fixed step of $k = 20$ after a random starting point is systematic sampling.",jwv25bofjc:q,"1n0bhlfzc7p":"Cluster sampling","1shthsjvnr7":"Simple random sampling",d7lexe3ane:A,j88ypk55hx:C,"2eeef7vh36r":"A company has 400 male and 600 female employees. With a proportional stratified sample of size $n = 100$, how many women should be selected?","29hxt8v53k3":"40 people","1mv1658mp4z":"50 people","1x2320tzzxs":"60 people",dytio9laag:z,"188c2lsbhqy":"Share of women $= 600/1000 = 60\\% \\Rightarrow 100 \\times 60\\% = 60$ people.",nk8w5wm0x3:I,"5wh5l6bqd3":"A systematic step error","1b8w6s6f9lc":"No error at all","36pddrrziz":"A ratio scale without a 0 point","1ius7zb12nt":"A leading question that biases the answers","2dqxmf8lqu8":'Loaded wording ("far superior") pushes respondents to one side (leading question bias).',"1xruo4sp5zy":"You survey by sending a link to your classmates' group and receive 150 answers. Which conclusion is the most honest?","11xjm86sqzx":"Of the 150 people asked, 60% like buying through livestreams; this is a convenience sample, so it does not represent all students of the university","1odal1e7qap":"60% of all students at the university like buying through livestreams, because a sample above 30 people is large enough","28h23ht1k6u":"No observation at all can be drawn from this data","28iutu849c0":"60% of Vietnamese students like buying through livestreams","1sl9dnm0ulm":"A convenience sample still describes the group that was asked, but gives no basis for generalising. The writer needs to state that limit.","1khkutzd3iz":"Build a frequency table, choose a bar or pie chart, and recognise misleading charts.","19dja6qoj4t":`> Question for this lesson: **with the same table of figures, why does one chart help the boss decide in 5 seconds while another makes the whole room argue?**

After this lesson you can build a frequency table for qualitative data, choose the right chart and spot misleading ones *(CLO1, CLO3, CLO5)*.

## 1. Frequency tables

- **Frequency** $f_i$ is the number of times a group appears.
- **Relative frequency** is that group's share of all observations:

$$\\text{Relative frequency} = \\frac{f_i}{n} \\times 100\\%$$

The frequencies always add up to $n$, and the relative frequencies always add up to 100%. This is the simplest check, so do it every time you build a table.

> [!EXAMPLE] Example 1: How do customers pay?
> A shop has 200 orders in a week: 90 cash on delivery, 60 QR bank transfers, 44 e-wallet, 6 international cards.
> **Step 1, check the total:** $90 + 60 + 44 + 6 = 200$.
> **Step 2, relative frequency:** cash on delivery $90/200 = 45\\%$; QR $60/200 = 30\\%$; e-wallet $44/200 = 22\\%$; card $6/200 = 3\\%$.
> **Step 3, read the result:** the two ways of paying in advance by phone add up to 52%, more than half of the orders.
> **Suggested action:** put the QR code at the top of the payment page, and try a small discount for prepaid orders to reduce returned parcels.

In Excel, use a \`PivotTable\` or \`=COUNTIF(range, "QR")\` to count frequencies.

## 2. Bar charts and pie charts

| | Bar chart | Pie chart |
| :--- | :--- | :--- |
| Question it answers | Which group is larger, and by how much? | What share of the total does each group have? |
| Suitable number of groups | From 2 to about 15 | At most 5 or 6 |
| Note | The value axis starts at 0, and the bars are separated | The total must be exactly 100% |

The human eye compares **lengths** more accurately than **angles**. So when in doubt, choose a bar chart. If the group names are long, use horizontal bars sorted in descending order.

## 3. Misleading charts

Three common types in advertising and reports:

- **A cut vertical axis.** Bars of 95 and 98 on an axis starting at 94 look as if one were four times the other, although they differ by only about 3%.
- **3D effects.** The part in front looks bigger than the part behind, even when the numbers are equal.
- **A pie chart for a multiple-answer question.** The total exceeds 100%, so the chart is wrong by nature.

Anyone who works with statistics is responsible for presenting them so that readers understand correctly, not just so that the figures look "good".

> [!TIP] Vietnam in focus: the structure of GDP in 2025
> According to the National Statistics Office, GDP in 2025 consisted of services 42.75%; industry and construction 37.65%; agriculture, forestry and fisheries 11.64%; and product taxes less subsidies 7.96%. The four parts add up to exactly 100%.
> There are only four groups and the total is 100%, so a pie chart is suitable. To compare the structure of 2025 with 2024, switch to a grouped bar chart.
> Source: [National Statistics Office, Socio-economic report for Q4 and the year 2025 (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

## Check yourself before the next lesson

A survey asks "Which platforms do you use?" and allows several answers. Results: Shopee 82%, TikTok Shop 65%, Lazada 20%. Which chart should you use?

*Answer: a bar chart. The total is 167%, above 100% because one person can choose several platforms, so a pie chart cannot be used.*`,"1hyaro2z1rl":"Form classes with Sturges' rule, build a cumulative frequency table and read the shape of a distribution.","1zdfp9jkol1":`> Question for this lesson: **with 32 different delivery times, how can you see "how long most orders take"?**

After this lesson you can group quantitative data, and draw and read a histogram *(CLO1, CLO2, CLO3)*.

## 1. Why group data

Quantitative data usually has many different values, each appearing only once or twice. A frequency table for every single value would summarise nothing. **Grouping** means collecting values that are close together into the same interval, called a class.

## 2. Four steps of grouping

**Step 1, choose the number of classes.** Sturges' rule gives a first suggestion:

$$k \\approx 1 + 3.322 \\times \\log_{10}(n)$$

**Step 2, calculate the class width:**

$$h = \\frac{x_{\\max} - x_{\\min}}{k}$$

**Step 3, round** $h$ **up to an easy number** such as 5, 10 or 50, then choose a neat starting point.

**Step 4, count the frequencies**, then calculate relative and cumulative relative frequencies.

Each value may belong to **exactly one class**. The usual convention is to include the lower limit and exclude the upper limit: the value 25 belongs to class $[25; 35)$, not to class $[15; 25)$.

> [!EXAMPLE] Example 1: Grouping 32 deliveries
> The fastest delivery took 15 minutes, the slowest 55 minutes, $n = 32$.
> **Step 1:** $k \\approx 1 + 3.322 \\times \\log_{10}(32) \\approx 1 + 3.322 \\times 1.505 \\approx 6$ classes.
> **Step 2:** $h = (55 - 15)/6 \\approx 6.7$ minutes.
> **Step 3:** 6.7 is awkward to read, so round up to 10 minutes and start from 15. This leaves 5 classes: $[15; 25)$, $[25; 35)$, $[35; 45)$, $[45; 55)$ and $[55; 65)$.
> **Why the last class is needed:** under the lower-limit convention the value 55 does not belong to $[45; 55)$, so there must be a class that contains it.
> **Step 4:** suppose you count 6, 14, 8, 3 and 1 orders in turn. The total is 32, matching the sample size.

The table built from this result:

| Time (minutes) | Frequency | Relative frequency | Cumulative relative frequency |
| :--- | :---: | :---: | :---: |
| From 15 to under 25 | 6 | 18.75% | 18.75% |
| From 25 to under 35 | 14 | 43.75% | 62.50% |
| From 35 to under 45 | 8 | 25.00% | 87.50% |
| From 45 to under 55 | 3 | 9.375% | 96.875% |
| From 55 to under 65 | 1 | 3.125% | 100% |

The **cumulative** column answers a management question at once: 87.5% of orders were delivered in under 45 minutes.

## 3. Histograms and the shape of a distribution

A **histogram** draws each class as a bar, with the bars **touching** because the data is continuous. This is the biggest difference from a bar chart.

- **Symmetric:** the two sides look nearly the same.
- **Skewed right:** most values are small, with a long tail to the right. The example above is of this type.
- **Skewed left:** most values are large, with a tail to the left.
- **Two peaks:** often a sign that two different groups are mixed, e.g. inner-city and suburban orders. Separate them and analyse each one.

Too few classes lose detail, and too many make the chart jagged. Sturges' rule is only a starting point, so try a few options.

In Excel: select the data, go to Insert, choose Histogram, then adjust Bin width. Or use \`=FREQUENCY(data, upper_limits)\`. Note that both tools include the **upper limit** in the class, the opposite of the convention above, so results may differ for values exactly on a boundary.

## 4. Box plots

A **box plot** summarises data with five numbers: minimum, $Q_1$, median, $Q_3$, maximum. It is especially useful for comparing several groups side by side and for spotting outliers. How to calculate outliers is covered in Lesson 4.3.

> [!WARNING] Common exam mistakes
> **Using a bar chart for continuous data**, or drawing a histogram with gaps between the bars.
> **Letting two classes overlap**, such as 15–25 and 25–35, without saying which class the value 25 belongs to.
> **Rounding the class width down.** The last class then fails to contain the largest value. Round up.

## Check yourself before the next lesson

A sample has 100 observations, with a minimum of 20 and a maximum of 90. How many classes does Sturges' rule suggest, and how wide is each class?

*Answer: k ≈ 1 + 3.322 × 2 ≈ 7.6, rounded to 8 classes. The width is 70/8 = 8.75, rounded up to 10.*`,"1mpde53o4e7":"Draw line charts and scatter plots, and calculate period-on-period, fixed-base and average growth rates.","25pnzay4ymf":`> Question for this lesson: **revenue in February fell 20% from January. Should you worry?**

After this lesson you can calculate the growth indicators of a time series and choose the right point of comparison *(CLO2, CLO4)*.

## 1. Time series and line charts

A **time series** is a set of values of the same indicator, recorded in time order. Draw it as a **line chart**, with time on the horizontal axis. When reading it, separate three components:

- **Trend:** the long-term direction, up or down.
- **Seasonality:** fluctuations that repeat every year, e.g. the peak before Tet.
- **Irregular:** changes caused by one-off events.

## 2. Three ways to measure growth

Let $y_t$ be the value in period $t$ and $y_1$ the value in the first period.

| Indicator | Formula | Question it answers |
| :--- | :--- | :--- |
| Period-on-period growth rate | $(y_t - y_{t-1})/y_{t-1}$ | How does this period compare with the one just before? |
| Fixed-base growth rate | $(y_t - y_1)/y_1$ | How much has it grown since the start? |
| Average growth rate | $\\sqrt[n-1]{y_n/y_1} - 1$ | How much does it grow per period on average? |

The average growth rate must use the **geometric mean**, not the arithmetic mean, because each period grows from the level of the previous one.

> [!EXAMPLE] Example 1: Four years of revenue at a store
> Revenue (million VND): year 1 is 1,000, year 2 is 1,200, year 3 is 1,800, year 4 is 1,620.
> **Period-on-period:** year 2 up $200/1\\,000 = 20\\%$; year 3 up $600/1\\,200 = 50\\%$; year 4 down $180/1\\,800 = 10\\%$.
> **Fixed-base, year 4:** $(1\\,620 - 1\\,000)/1\\,000 = 62\\%$.
> **Average per year:** $\\sqrt[3]{1\\,620/1\\,000} - 1 = \\sqrt[3]{1.62} - 1 \\approx 17.4\\%$.
> **The wrong way:** $(20\\% + 50\\% - 10\\%)/3 = 20\\%$. With steady growth of 20% a year, year 4 would have to reach $1\\,000 \\times 1.2^3 = 1\\,728$ million, which does not match 1,620.

## 3. Choosing the point of comparison

- **Against the previous period:** sensitive, shows change quickly, but is distorted by seasonality.
- **Against the same period last year:** removes much of the seasonal effect; suitable for retail, tourism and fashion.

Back to the opening question: February has fewer days and may contain Tet. Compare it with last year's Tet month before drawing a conclusion. Note that Lunar New Year moves between January and February, so many businesses combine the two months for comparison.

> [!NOTE] Percent and percentage points
> A conversion rate that rises from 2% to 3% has risen by **1 percentage point**, but by **50%** relative to the old level. Both statements are correct, so make clear which one you are using.

> [!TIP] Vietnam in focus: quarterly GDP growth
> According to the National Statistics Office, GDP grew by 7.05%, 8.16%, 8.25% and 8.46% in the four quarters of 2025, and by 8.02% for the whole year.
> All these figures compare with **the same period last year**, not with the previous quarter. So you may not add up the four quarters, nor say that "Q4 grew 8.46% compared with Q3".
> Source: [National Statistics Office, Socio-economic report for Q4 and the year 2025 (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

## 4. Two quantitative variables: the scatter plot

To see whether two variables move together, such as advertising cost and revenue, use a **scatter plot**. Each point is one observation. Points rising from left to right show a positive relationship, and falling points show a negative one.

Remember that **correlation is not causation**. Ice cream sales and drownings both rise in summer, but the common cause is hot weather.

> [!WARNING] Common exam mistakes
> **Taking the arithmetic mean of growth rates** to get the average growth rate. You must take the root of order $n - 1$ of the last value over the first.
> **Miscounting the periods.** Four years of data contain only three increases, so use the cube root (order 3).
> **Writing "up 1%" when you mean "up 1 percentage point".**

## End-of-chapter self-check

The number of orders rose from 500 to 720 over two years. What is the average annual growth rate?

*Answer: 720/500 = 1.44; the square root of 1.44 is 1.2. So the average growth is 20% a year.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chapter 2 on descriptive statistics.`,"1zlwl8bu3kx":"6 cards on choosing the right chart for each type of variable and Sturges' grouping formula.","1ldlbqhepb1":"What is the basic difference between a bar chart and a histogram?","1cd1suotae":"A bar chart is for QUALITATIVE data (separate bars); a histogram is for grouped QUANTITATIVE data (touching bars).","19dsc47fryq":"What is Sturges' formula for the number of classes $k$ given the sample size $n$?","1169v7l4moc":"$k \\approx 1 + 3.322 \\log_{10}(n)$, with class width $h = (X_{\\max} - X_{\\min}) / k$.",k8buronqa6:N,"119xmqx5cej":"A scatter plot.","1zt8po6jmnt":"Which chart is best for detecting outliers and viewing quartiles?",csk1co0ctt:E,"28j22as7br0":"What is the most suitable chart for tracking revenue over 12 consecutive months?",cf5pwxv0ga:_,dedah05sos:O,iz0kbwlb2o:j,"250pa0li4xq":"Submit a Google Sheets / Excel link & a short report analysing 1 business dataset, graded with Rubric RUB002.","1ugqjhqvet7":`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

Task (contributes to CLO1, CLO2, CLO3, CLO4, CLO5):
1. Collect or choose 1 real business dataset (at least $n = 30$ observations, with at least 2 qualitative and 2 quantitative variables — it may come from GSO, Kaggle or a student survey).
2. Set up a proper data table and state the measurement scale (NOIR) of each variable.
3. Build a frequency table for 1 qualitative variable (draw a bar/pie chart) and group 1 quantitative variable (calculate $k, h$, build a frequency and cumulative relative frequency table, and draw a histogram).
4. Write 3 observations from your charts that support a business decision.

---
📋 ASSIGNMENT RUBRIC (RUB002 — from Syllabus 075456):
• Format / presentation (5% — 0.5 points): Clear, logical, well organised.
• Content (95% — 9.5 points): Meets 100% of the marking scheme (correct method, accurate Excel/SPSS calculations, clear business interpretation).`,"1p61hn70dv8":"Paste a Google Sheets / Google Docs / Google Drive link (set to Anyone with the link can view)...",kd78eagv2s:D,"163d6hkzsbq":"Clear, logical, well-organised presentation; tables and charts have titles and complete units of measurement.","22s3z5s0m0d":"Content (per the marking scheme)","16avp3n6klj":"Chooses the right measurement scale and statistical formula, calculates accurately in Excel/SPSS, interprets the results convincingly to support a business decision, and keeps the data honest.","1zy19pai2j8":"A timed quiz on choosing charts, frequency tables and grouping rules.","19kz4f6goj8":`Which chart best shows the frequency distribution of the continuous quantitative variable "Employees' monthly income"?`,ix27jkiyxs:W,"173ozblvdlp":"Histogram",pbfe2q1ov4:H,"1ulv8nhjxnw":"Pie chart",rw7edz6bjt:L,"57p0nuy20k":'Which chart is best for examining the correlation between "Hours of advertising" and "Number of orders sold"?',"28tzn0dg2zh":"Scatter plot",etcn6eab1r:V,"19iwynsfdnw":"One-way frequency table",v5ixz68uvu:R,k5nb9r1422:P,"2cnfpu3uiqo":"70 million",vp6b0tii6s:M,zj70n8sxjc:B,"2wo998y4r5":"100 million",eilam9qxg9:F,"2fzggb587ah":"In a frequency table of 200 orders, 44 were paid by e-wallet. The relative frequency of this group is:",jnzs4kgemx:Q,"1h9fxdx0gc6":'Which chart gives the full "five-number summary" (Min, $Q_1$, Median, $Q_3$, Max) and clearly marks outliers?',rfe24w2jjw:G,xb0uhp3jxx:Y,"2gkl2hdhxkp":"Boxplot","1z3gecs3s8q":"A boxplot is designed specifically to show the five-number summary and the outliers.","1vmp07xdjop":"When a qualitative table has as many as 25 different provinces, why should you NOT use a pie chart?","1w2t8g6zock":"The shares add up to more than 100%","26pp6p341l1":"Excel cannot draw pie charts","2bdy3vzsfwa":"Pie charts are only for quantitative variables","1sb7fm00r65":"Too many thin slices are confusing and make shares hard to compare accurately","6mcvf5aiqp":"With many categories, a horizontal bar chart in descending order is far easier to read and compare than a pie chart.","13mvkfg62xo":"A shop's revenue over three years was 400, 500 and 576 million VND. The average annual growth rate is:","12ds49ympcd":"The last value over the first is 576/400 = 1.44. There are two increases, so take the square root, which gives 1.2, i.e. 20% a year. The answer 44% is the fixed-base growth rate.","9bzponx2ct":"This February (the Tet month), a clothing store's revenue fell 15% from January but rose 12% from last year's Tet month. Which statement is the most reasonable?","7mvb0v3xg8":"The 12% rise reflects better business results, because the year-on-year comparison removes much of the seasonal effect","9zxelm35sh":"The store is in decline, because this month's revenue is lower than last month's","231ggi3b75":"The two figures contradict each other, so there must be a calculation error",qsu2pebbps:U,"26bn37zpktw":"Clothing retail is highly seasonal around Tet, so comparing with the same period makes more sense than comparing with the previous month. The two figures have different bases and must not be added.",rw0m6tx0a4:X,zel220r0sr:Z,"57l789ok4x":"Measure variability and compare the consistency of two carriers and two stores.","2b2uffokn4y":`> Question for this lesson: **two carriers both deliver in 24 hours on average. Why do customers praise one and complain about the other?**

After this lesson you can calculate the range, variance, standard deviation and coefficient of variation, and use them to compare consistency *(CLO1, CLO3, CLO4)*.

## 1. Why the mean alone is not enough

The mean tells you **where** the data centre. Measures of dispersion tell you whether the data lie **close to or far from** that level. In business, dispersion is often the risk itself: deliveries sometimes early and sometimes late, revenue sometimes high and sometimes low.

## 2. The range

$$R = x_{\\max} - x_{\\min}$$

The range is very easy to calculate but relies only on the two extreme values, so one outlier is enough to inflate it. Use it for a quick look, not for a conclusion.

## 3. Variance and standard deviation

The idea is to measure how far each value is from the mean and then combine the distances. If we simply add the deviations $(x_i - \\bar{x})$, the result is always 0, because the positive and negative parts cancel out. So we square them before adding.

**Sample variance:**

$$s^2 = \\frac{\\sum_{i=1}^{n}(x_i - \\bar{x})^2}{n-1}$$

**Sample standard deviation:**

$$s = \\sqrt{s^2}$$

Variance is in squared units (hours², VND²), which is hard to interpret. Taking the square root returns the result to its original unit, so business reports usually use the standard deviation.

### Why divide by n − 1?

We measure deviations from $\\bar{x}$, a number taken from the same sample, so they are usually smaller than deviations from the true $\\mu$. Dividing by $n - 1$ makes up for this underestimate. If you have data for the **entire** population, divide by $N$.

| | Sample | Population |
| :--- | :--- | :--- |
| Mean | $\\bar{x}$ | $\\mu$ |
| Variance | $s^2$, divided by $n-1$ | $\\sigma^2$, divided by $N$ |
| Excel: variance | \`=VAR.S()\` | \`=VAR.P()\` |
| Excel: standard deviation | \`=STDEV.S()\` | \`=STDEV.P()\` |

> [!EXAMPLE] Example 1: Two carriers with the same 24-hour mean
> Delivery times of 5 orders by carrier A (hours): 22, 24, 24, 25, 25. By carrier B: 12, 18, 24, 30, 36.
> **Step 1, mean:** both carriers total 120 hours, so $\\bar{x} = 120/5 = 24$ hours.
> **Step 2, sum of squared deviations for A:** $(-2)^2 + 0^2 + 0^2 + 1^2 + 1^2 = 6$.
> **Step 3, sum of squared deviations for B:** $(-12)^2 + (-6)^2 + 0^2 + 6^2 + 12^2 = 360$.
> **Step 4, variance:** $s_A^2 = 6/4 = 1.5$ and $s_B^2 = 360/4 = 90$.
> **Step 5, standard deviation:** $s_A = \\sqrt{1.5} \\approx 1.22$ hours and $s_B = \\sqrt{90} \\approx 9.49$ hours.
> **Conclusion:** carrier A is almost always on time. Carrier B has one order at 12 hours and another at 36 hours, so the shop cannot make firm promises to customers. In this sample, A is more reliable even though the means are equal.

Each carrier here has only 5 orders, enough to practise the formula but not enough to sign a contract. Chapter 5 shows how to calculate the sample size you need.

## 4. The coefficient of variation

Is a standard deviation of 2 million VND large or small? The answer depends on the mean. The **coefficient of variation** compares the standard deviation with its own mean:

$$CV = \\frac{s}{\\bar{x}} \\times 100\\%$$

Because $CV$ has no unit, you can compare two datasets with different units or very different scales.

> [!EXAMPLE] Example 2: Which store has more stable revenue?
> Store 1 has mean revenue of 20 million VND a day and a standard deviation of 4 million. Store 2 has mean revenue of 5 million VND and a standard deviation of 2 million.
> **Looking only at the standard deviation:** store 2 seems more stable, because 2 million is less than 4 million.
> **Calculate the coefficient of variation:** $CV_1 = 4/20 = 20\\%$ and $CV_2 = 2/5 = 40\\%$.
> **Conclusion:** relative to its size, store 2's revenue fluctuates twice as much. When planning cash, store 2 needs a larger reserve as a share of revenue.

Do not use $CV$ when the mean is close to 0 or when the data include negative numbers, such as profits that alternate with losses. The denominator is then too small or changes sign, and the result loses its meaning.

## 5. Which measure should you choose?

| Purpose | Use |
| :--- | :--- |
| A quick look at the spread | Range |
| Reporting variability in the original unit | Standard deviation |
| Comparing groups with different units or scales | Coefficient of variation |
| Further calculation in estimation and testing | Variance, standard deviation |

> [!TIP] Vietnam in focus: consistency matters as much as speed
> When selling on e-commerce platforms, shops usually have to commit to processing and delivery times.
> When choosing a carrier, ask for the delivery times of **each order** instead of a single average, then calculate the standard deviation for each province yourself. Two carriers with the same mean can still differ greatly in the number of late orders.

> [!WARNING] Common exam mistakes
> **Dividing by n instead of n − 1.** If the question says "sample" or "random survey", divide by $n - 1$ and use \`STDEV.S\`.
> **Forgetting the square root**, then giving the variance where the standard deviation is asked. Check the unit of your answer.
> **Comparing the standard deviations of two groups of very different scale.** In this case you must use $CV$.

## Check yourself before the next lesson

A sample has 4 values: 2, 4, 6, 8. Calculate the sample variance, the sample standard deviation and the coefficient of variation.

*Answer: the mean is 5 and the sum of squared deviations is 20. The sample variance is 20/3 ≈ 6.67; the standard deviation ≈ 2.58; the coefficient of variation ≈ 51.6%.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), the chapter on descriptive statistics.`,"1ro7g3fkljb":"Use z-scores, the 68–95–99.7 rule and quartiles to make decisions and write honest conclusions.","1m3rcvihh8b":`> Question for this lesson: **once you have the mean and the standard deviation, how do you use them to make a decision?**

After this lesson you can read the position of a value within a dataset, detect outliers and write an honest conclusion for a report *(CLO4, CLO5)*. This is the application part, combining the two groups of measures from Lessons 4.1 and 4.2.

## 1. The z-score

$$z = \\frac{x - \\bar{x}}{s}$$

The z-score tells you **how many standard deviations** a value lies from the mean. A positive sign means above the mean, a negative sign below it. Because it has no unit, z helps compare things that are not on the same scale.

For example, you score 8.0 in Statistics (class mean 7.0, standard deviation 1.0) and 8.5 in Marketing (class mean 8.0, standard deviation 0.5). In both subjects $z = +1$, so relative to the class you stand in the same position, although the marks differ.

## 2. The empirical rule 68–95–99.7

If the data are roughly bell-shaped and symmetric:

| Interval | Share of data in the interval |
| :--- | :--- |
| $\\bar{x} \\pm 1s$ | About 68% |
| $\\bar{x} \\pm 2s$ | About 95% |
| $\\bar{x} \\pm 3s$ | About 99.7% |

> [!EXAMPLE] Example 1: How many minutes should you promise for delivery?
> A restaurant finds that its delivery times are roughly bell-shaped, with a mean of 30 minutes and a standard deviation of 5 minutes.
> **Promise 30 minutes:** the distribution is symmetric around 30, so about 50% of orders will be late.
> **Promise 40 minutes:** this is the level $\\bar{x} + 2s$. About 95% of orders lie between 20 and 40 minutes, and the remaining 5% is split equally between the two sides, so only about 2.5% of orders are late.
> **Decision:** if each late order earns a voucher of 20 thousand VND, then for every 1,000 orders the 30-minute promise costs about $500 \\times 20 = 10\\,000$ thousand VND, i.e. 10 million VND. The 40-minute promise costs about $25 \\times 20 = 500$ thousand VND.
> **What else to weigh:** a 40-minute promise may discourage customers from ordering. Statistics tells you the price of each promise; choosing one is a business decision.

> [!NOTE] When the data are not bell-shaped
> Do not apply the 68–95–99.7 rule to strongly skewed data such as income or order values. In that case you can use Chebyshev's inequality: for **any** distribution, at least 75% of the data lie within 2 standard deviations of the mean.

## 3. Detecting outliers

**Method 1, using z-scores.** A value with $z$ greater than 3 or less than −3 is usually considered an outlier.

**Method 2, using quartiles.** $Q_1$ and $Q_3$ are the two points that cut off the smallest 25% and the largest 25% of the data. The distance between them is the interquartile range $IQR = Q_3 - Q_1$. A value outside the following interval is considered an outlier:

$$[\\,Q_1 - 1.5 \\times IQR;\\; Q_3 + 1.5 \\times IQR\\,]$$

> [!EXAMPLE] Example 2: Two methods give two different answers
> Take the 10 days of orders from Lesson 4.1 again: 42, 45, 45, 48, 50, 52, 55, 58, 60, 145. We already have $\\bar{x} = 60$.
> **Method 1:** the sum of squared deviations is 8,336, so $s = \\sqrt{8336/9} \\approx 30.4$ and $z = (145 - 60)/30.4 \\approx 2.8$. The result does not exceed 3, so this method **misses** the mega-sale day.
> **Method 2:** \`=QUARTILE.INC\` gives $Q_1 = 45.75$ and $Q_3 = 57.25$, so $IQR = 11.5$. The upper limit is $57.25 + 1.5 \\times 11.5 = 74.5$. Because 145 is greater than 74.5, the mega-sale day **is an outlier**.
> **Why they differ:** the value 145 itself inflates the standard deviation, and so hides itself. With small samples, prefer the quartile method.

## 4. What to do once you find an outlier

An outlier does not mean the data are wrong. Look for the cause before deciding:

1. **Data entry error**, e.g. typing 4,500 instead of 450: correct it from the original document.
2. **A real but special event**, e.g. a mega-sale day: keep it, and analyse normal days and promotion days separately.
3. **Cause unknown:** report both results, with and without the value.

Whichever you choose, you must **state which value was removed and why**. Quietly deleting figures to get nicer results is a breach of academic integrity.

## 5. Writing a conclusion from the numbers

A good conclusion has four parts: the typical level, the variability, any anomaly, and the implication for the decision. Applied to the shop in Example 2:

> "On normal days the shop sells about 50 orders (the median of 9 days, ranging from 42 to 60 orders). The mega-sale day reached 145 orders, almost three times a normal day, so it was separated out. We propose staffing the packing team for 60 orders a day and hiring extra people for mega-sale days."

Compared with "The shop sells an average of 60 orders a day", the paragraph above lets a manager act at once.

> [!TIP] Vietnam in focus: separate mega-sale days from normal days
> Double-digit days such as 9/9, 11/11 and 12/12 and the period before Tet usually have order volumes very different from normal days. If you mix them into one average and use it to plan stock, you will probably overstock for normal days and still run short on peak days.
> A simple approach is to add a "Day type" column to the data table, then use a \`PivotTable\` to calculate each type separately.

> [!WARNING] Common exam mistakes
> **Forgetting to halve the tails.** About 5% lies outside 2 standard deviations, but only about 2.5% on each side.
> **Applying the 68–95–99.7 rule to skewed data.** Read carefully whether the question says the distribution is nearly normal.
> **Dropping the minus sign of z.** The minus sign has a meaning: the value is below the mean.

## End-of-chapter self-check

The weights of coffee packs are roughly bell-shaped, with a mean of 500 grams and a standard deviation of 4 grams. About what percentage of packs weigh less than 492 grams?

*Answer: 492 grams corresponds to z = (492 − 500)/4 = −2. About 5% lies outside 2 standard deviations, split equally between the two sides, so about 2.5% of packs weigh less than 492 grams.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), the chapter on descriptive statistics.`,"28s8rp68j02":"6 quick cards on Mean/Median/Mode, $s^2$ divided by $(n-1)$, the coefficient of variation $CV$ and the 68–95–99.7% rule.","25s08bmdcbr":"When data contain a very large outlier (such as income), should the mean or the median represent them?",eosdwcoon3:J,"32lxu8dmcb":"Is the denominator of the SAMPLE variance ($s^2$) $n$ or $n - 1$?","1xw1moiycuz":"It is $n - 1$ (degrees of freedom, Bessel's correction, which makes $s^2$ an unbiased estimator of $\\sigma^2$).",uy8nqyk6x2:K,"1lodwjoau62":"When comparing the dispersion/risk of 2 datasets with different UNITS or very different MEANS.","1v5yfzj2wym":"What is the empirical rule for a bell-shaped (normal) distribution?","131p02kx2vf":"About $68\\%$ of the data lie within $\\bar{x} \\pm 1s$; $95\\%$ within $\\bar{x} \\pm 2s$; and $99.7\\%$ within $\\bar{x} \\pm 3s$.",yhzm334fjg:ee,rq4a9ij4yf:te,"275rsuxqrwg":"What is the z-score formula and what does it mean?",usbgz5r0sm:ae,"1smadlny2xf":"A timed quiz to practise calculating the mean, median, $s^2, s, CV$ and z-scores.","1viayge3m8d":"The incomes (million VND) of 5 employees are 12, 106, 8, 14, 10. The median of the sample is:","40dv753uvd":"106 million VND","2ee74e12e74":"12 million VND",lbncbs3hk3:ne,"24z3qbmaqwi":"8 million VND","63e539cvab":"In ascending order: 8, 10, 12, 14, 106. The middle value is 12. The answer 30 is the mean (150/5), pulled up by the value 106. The answer 8 is the middle number before sorting.",yxg4rsks7s:se,oopn3vgtl8:oe,mhppklj6v4:ie,"17w9uke7jxo":"They cannot be compared because the means differ","1hyplp0xbuq":"The two stocks have the same relative risk","1ejhk2h2suc":"The coefficient of variation is 2/10 = 20% for A and 3/20 = 15% for B. When the means differ, compare using the coefficient of variation instead of the standard deviation.","1w6p7ag0a4b":"A sample has 4 values: 2, 4, 6, 8. The sample variance is:","116a1v9nv0g":"The mean is 5 and the sum of squared deviations is 9 + 1 + 1 + 9 = 20. Dividing by n − 1 = 3 gives 6.67. The answer 5.00 comes from dividing by n = 4; the answer 2.58 is the standard deviation.","2e4u5h8k4h8":"A class's exam scores have a mean of 7.0 and a standard deviation of 1.0. A student who scores 5.5 has a z-score of:","2f9afg5w75y":"z = (5.5 − 7.0)/1.0 = −1.5. The minus sign shows that this score is below the class mean.","2aj52t6r6uo":"In Excel, which function calculates the standard deviation of a sample?",adjb4nfdw4:re,"1euegsinbd7":"For roughly bell-shaped data, about what percentage of values lie within 2 standard deviations of the mean?","253f412ofz9":"By the empirical rule: about 68% within 1 standard deviation, 95% within 2 and 99.7% within 3.","2c733rb6e5o":"Channel A has 800 orders with a mean value of 200 thousand VND each. Channel B has 200 orders with a mean value of 400 thousand VND each. The mean value of all 1,000 orders is:","1d75it4l2w4":"240 thousand VND","2534nluh1ik":"300 thousand VND","2aayhmhzfvo":"280 thousand VND","77vsfnwpyu":"260 thousand VND",luhtyj7nyj:he,"60mrm52g8b":"Delivery times are roughly bell-shaped, with a mean of 40 minutes and a standard deviation of 6 minutes. If the restaurant promises delivery within 52 minutes, about what percentage of orders will be late?",j8ejcda74d:le,"11yomu6ipxs":"Understand the standard error and calculate confidence intervals for a mean with the z and t distributions.","1s9k9w2vp8l":`> Question for this lesson: **a survey of 100 orders gives a mean of 450 thousand VND. In what range does the true mean of all orders lie?**

After this lesson you can calculate and interpret a confidence interval for a population mean *(CLO1, CLO4)*.

## 1. Point estimates and interval estimates

A **point estimate** uses a single number: take $\\bar{x}$ to guess $\\mu$. It is simple, but almost certainly off by some amount, and it does not say by how much.

An **interval estimate** gives a range of values with a confidence level. The general form is:

$$\\text{Point estimate} \\pm \\text{Margin of error}$$

Think of fishing: a point estimate is throwing a spear, an interval estimate is casting a net. A wide net catches more easily, but if it is too wide the result is no longer useful.

## 2. The standard error

If you draw many different samples, each gives a different $\\bar{x}$. The standard deviation of those $\\bar{x}$ values is called the **standard error**:

$$SE = \\frac{\\sigma}{\\sqrt{n}}$$

Two things follow from this formula:

- The more the data vary, the less precise the estimate.
- A larger sample is more precise, but only with the **square root**. To halve the error, you must make the sample four times as large.

The **central limit theorem** says that when the sample is large enough (the usual mark is $n \\ge 30$), $\\bar{x}$ is approximately normally distributed, even if the original data are not. This is why the formulas below can be used so widely.

## 3. Formulas for the mean

**When the population** $\\sigma$ **is known:**

$$\\bar{x} \\pm z_{\\alpha/2} \\times \\frac{\\sigma}{\\sqrt{n}}$$

**When** $\\sigma$ is unknown (almost every real situation), replace it with $s$ and use the $t$ distribution with $df = n - 1$ degrees of freedom:

$$\\bar{x} \\pm t_{\\alpha/2,\\,n-1} \\times \\frac{s}{\\sqrt{n}}$$

The $t$ distribution has thicker tails than $z$, to make up for the fact that we must also estimate $s$. When $n$ is large, $t$ approaches $z$, so many textbooks allow $z$ when $n \\ge 30$.

| Confidence level | z value | t value for df = 15 | t value for df = 99 |
| :---: | :---: | :---: | :---: |
| 90% | 1.645 | 1.753 | 1.660 |
| 95% | 1.960 | 2.131 | 1.984 |
| 99% | 2.576 | 2.947 | 2.626 |

> [!EXAMPLE] Example 1: Mean order value, large sample
> A sample of 100 orders has $\\bar{x} = 450$ thousand VND and $s = 80$ thousand VND. Find the 95% confidence interval.
> **Step 1, standard error:** $80/\\sqrt{100} = 8$ thousand VND.
> **Step 2, margin of error:** $1.96 \\times 8 = 15.68$ thousand VND.
> **Step 3, confidence interval:** from $450 - 15.68 = 434.32$ to $450 + 15.68 = 465.68$ thousand VND.
> **Interpretation:** with 95% confidence, the mean order value of all orders lies between 434 and 466 thousand VND.
> **Implication:** if the shop sets free shipping from 500 thousand VND, this is above the upper limit, so customers must buy more than in a usual order. That is exactly the purpose of the policy.

> [!EXAMPLE] Example 2: A small sample needs t
> A coffee shop times the preparation of 16 cups: $\\bar{x} = 4.2$ minutes, $s = 0.8$ minutes. Assume preparation time is approximately normal.
> **Step 1:** $df = 16 - 1 = 15$; the table gives $t = 2.131$ at 95% confidence.
> **Step 2, standard error:** $0.8/\\sqrt{16} = 0.2$ minutes.
> **Step 3, margin of error:** $2.131 \\times 0.2 \\approx 0.43$ minutes.
> **Result:** from 3.77 to 4.63 minutes.
> **If you use z by mistake:** the margin of error is $1.96 \\times 0.2 \\approx 0.39$ minutes, so the interval is narrower than it should be. You would be overconfident.

In Excel: \`=CONFIDENCE.T(0.05, s, n)\` gives the margin of error with t; \`=T.INV.2T(0.05, 15)\` gives the value 2.131.

## 4. Understanding "95% confidence" correctly

If you repeated the sampling many times and built an interval each time, about 95% of those intervals would contain the true $\\mu$. The confidence level describes the **method**, not one particular interval.

So avoid these two statements:

- "95% of orders have a value between 434 and 466 thousand VND". Wrong, because the interval is about the **mean**, not about individual orders.
- "The probability that $\\mu$ lies in this interval is 95%". Not rigorous, because $\\mu$ is a fixed number; only the interval changes from sample to sample.

## Check yourself before the next lesson

A sample of 64 customers has mean spending of 200 thousand VND and $s = 40$ thousand VND. Calculate the 95% confidence interval, using $z = 1.96$.

*Answer: the standard error is 40/8 = 5; the margin of error is 9.8. The confidence interval runs from 190.2 to 209.8 thousand VND.*`,"19841wtjx1c":"Build a confidence interval for a proportion, decide how many people to survey, and read comparison results.","1x6lb4kuk5o":`> Question for this lesson: **how many people do you need to survey?**

After this lesson you can build a confidence interval for a proportion, calculate the sample size and explain that choice to others *(CLO1, CLO3, CLO4)*.

## 1. A confidence interval for a proportion

Many business questions are about proportions: the share of returning customers, the satisfaction rate, the conversion rate. From a sample where $x$ out of $n$ people meet the condition, we have $\\hat{p} = x/n$ and:

$$\\hat{p} \\pm z_{\\alpha/2} \\times \\sqrt{\\frac{\\hat{p}(1-\\hat{p})}{n}}$$

The formula works when the sample is large enough: both $n\\hat{p}$ and $n(1-\\hat{p})$ are at least 5. Some textbooks require at least 10.

> [!EXAMPLE] Example 1: What percentage of customers like the new packaging?
> Of 400 customers asked, 240 like the new packaging. Find the 95% confidence interval.
> **Step 1:** $\\hat{p} = 240/400 = 0.6$. Check: $400 \\times 0.6 = 240$ and $400 \\times 0.4 = 160$, both large enough.
> **Step 2, standard error:** $\\sqrt{0.6 \\times 0.4/400} \\approx 0.0245$.
> **Step 3, margin of error:** $1.96 \\times 0.0245 \\approx 0.048$, i.e. 4.8 percentage points.
> **Result:** from 55.2% to 64.8%.
> **Decision:** even the lower limit is above 50%, so there are grounds to say that most customers like the new packaging.
> **If you asked only 40 customers with the same 60% share:** the margin of error rises to about 15.2 percentage points, and the interval runs from 44.8% to 75.2%. It includes values below 50%, so you cannot conclude yet.

## 2. Sample size for a proportion

Let $E$ be the largest margin of error you can accept:

$$n = \\frac{z_{\\alpha/2}^2 \\times p(1-p)}{E^2}$$

Where do you get $p$ if it is unknown? There are three ways: use earlier research, run a pilot survey, or use $p = 0.5$. The product $p(1-p)$ is largest when $p = 0.5$, so the last way always gives a safe sample size.

**Always round up**, because rounding down pushes the error above the permitted level.

## 3. Sample size for a mean

$$n = \\left(\\frac{z_{\\alpha/2} \\times \\sigma}{E}\\right)^2$$

> [!EXAMPLE] Example 2: Planning sample size and budget
> A chain of stores wants to know its share of satisfied customers, with 95% confidence and a maximum error of 5 percentage points. Each questionnaire costs 20 thousand VND.
> **Sample size:** $n = 1.96^2 \\times 0.25/0.05^2 = 384.16$, rounded up to 385 people.
> **Cost:** $385 \\times 20 = 7\\,700$ thousand VND, i.e. 7.7 million VND.
> **If you want an error of only 2.5 percentage points:** $n = 1.96^2 \\times 0.25/0.025^2 = 1\\,536.64$, rounded up to 1,537 people, at a cost of 30.74 million VND.
> **Conclusion:** the error halves, but the cost rises almost fourfold. Ask the decision maker: would a difference of 2.5 percentage points change the decision? If not, stop at 385 people.
> **Remember to allow for non-response:** if only about 40% of recipients will answer, you need to send $385/0.4 \\approx 963$ invitations.

## 4. Three factors that change the width of a confidence interval

| Change | Confidence interval |
| :--- | :--- |
| Raise the confidence level from 95% to 99% | Wider |
| Increase the sample size | Narrower |
| More variable data | Wider |

> [!TIP] Vietnam in focus: error in official statistics
> The National Statistics Office reported an unemployment rate of 2.22% among working-age people in 2025. The figure comes from a labour force survey of a **sample** of households, not from asking every worker in the country, so it also has a sampling error.
> When comparing two very close figures, e.g. 2.22% and 2.24%, do not rush to write "unemployment rose". The difference may be smaller than the error.
> Source: [National Statistics Office, Socio-economic report for Q4 and the year 2025 (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

> [!WARNING] Common exam mistakes
> **Using 5 instead of 0.05** when calculating the sample size for a proportion. You must convert percentages to decimals.
> **Rounding 384.16 to 384.** Sample sizes are always rounded up; the answer is 385.
> **Thinking the sample must be a fixed share of the population**, e.g. "10% of the population". For large populations, the sample size hardly depends on the population size.

## End-of-chapter self-check

You want to estimate mean delivery time with a maximum error of 2 minutes at 95% confidence, knowing that $\\sigma = 12$ minutes. How many orders do you need?

*Answer: n = (1.96 × 12/2)² = 11.76² ≈ 138.3, rounded up to 139 orders.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chapter 8 on confidence intervals.`,"1p8f8gqcgu1":"6 quick cards on the values $z_{\\alpha/2}$, when to use $Z$ vs $t$, confidence intervals for proportions, and sample size.",eykqn11jrj:ce,"11omt9kgrcu":"When estimating a mean $\\mu$, when must you use the $t$ distribution instead of $Z$?",wewpvgoyx0:ue,"22wq5ntnc42":"If you make the sample size $n$ 4 times larger (same confidence level), how does the width of the confidence interval change?","1bgkmcfzxdt":"It shrinks by HALF (because the margin of error is inversely proportional to $\\sqrt{n}$).",y5j1idg45e:de,"1pxcbjubko1":"WIDER (because $z_{\\alpha/2}$ rises from $1.96$ to $2.576$ → you trade precision for certainty).",sz990ssf0m:me,l484l9ky8o:pe,"2cvizoobpmp":"$\\hat{p} = 0.5$ (because the product $\\hat{p}(1-\\hat{p}) = 0.25$ is at its maximum, giving the safest sample size).","1vxcr0bach2":"Submit a link to your complete solution (Docs/Excel) estimating $\\mu, p$ and testing a one-sample hypothesis, graded with Rubric RUB002.",bcqd2efp1x:fe,"2b2pcsys4pm":"Paste a Google Docs / Google Sheets / Google Drive link (set to Anyone with the link can view)...","1qfgd98aqhn":"A timed quiz to practise margins of error, $Z/t$ confidence intervals, proportions and sample size.","2b6g34xhj3o":"A sample of $n = 64$ customers has mean spending $\\bar{x} = 200$ thousand and $s = 40$ thousand. The margin of error at 95% confidence ($z = 1.96$) is:","29x58vcg6y2":"5.0 thousand VND","1d09vjepmri":"19.6 thousand VND",hle8yw38h1:ge,"17yrox73mkf":"9.8 thousand VND","1fw5c19pnn2":"$ME = 1.96 \\times (40 / \\sqrt{64}) = 1.96 \\times 5 = 9.8$ thousand VND.","2ba11z66n2x":"In a survey of $n = 400$ consumers, 240 people like the new packaging ($\\hat{p} = 0.6$). The standard error $\\sqrt{\\hat{p}(1-\\hat{p})/n}$ is:","6edjw43key":"With the same sample data, when the confidence level falls from 99% to 90%, the confidence interval will:",mk8ks6vdt0:ye,"1b9gln01zc2":"Shift its centre $\\bar{x}$","23n0ppcihuk":"Become narrower","1rdv4kvbkln":"Become wider","2ku98u3q53":"$z_{\\alpha/2}$ falls from $2.576$ to $1.645$, making the margin of error smaller → a narrower confidence interval.","5oqbz79ujb":"When estimating a population mean from a small sample of $n = 16$ with $\\sigma$ unknown (normal data), the degrees of freedom of the Student-$t$ distribution are:","1aau3bavhmh":"The degrees of freedom for a one-sample estimate are $df = n - 1 = 16 - 1 = 15$.",zk7y8hqt9a:ve,"15evat3zvui":"3","21v8q48r711":"6","10bzttjw66d":"1.5",vji03ouh1i:"9","1byy577zpnf":"The margin of error is inversely proportional to the square root of the sample size. To cut it to 1/3, the sample must grow by 3 squared, i.e. 9 times.","1zkyz2q7whk":"You want to estimate the share of satisfied customers with 95% confidence ($z = 1.96$) and a maximum margin of error $E = 0.05$ (no pilot survey, so use $\\hat{p} = 0.5$). The minimum sample size $n$ is:","1o7v165y173":"100 people","1ed01w5kz83":"196 people","1n1zmq6tf5q":"385 people","2f8dyg6jw40":"500 people","1gs5fier97m":"$n = (1.96^2 \\times 0.25) / 0.05^2 = 384.16 \\to$ round up to 385 people.","17gtyi0wm2p":"In a survey of 400 customers, the 95% confidence interval for the share who like the new logo is 47% to 57%. The company will change the logo only if there is evidence that most customers like it. Which conclusion fits?","1i0ai2wijij":"Change it, because the share in the sample is 52%, above 50%",lv3h13oqu8:$e,"26a7oxtg9u1":"Do not change it, because it has been proved that most customers do not like it",z6suv6jyes:be,"1el069dom7x":"The point estimate is 52%, but the confidence interval runs from 47% to 57%. The true share could still be below 50%, so the evidence is not sufficient. Nor does this prove that most customers dislike it.","1kvy2ee0jkm":"Set up the hypotheses H0 and H1, understand the two types of error and read a p-value correctly.",oe7dy06lum:we,"1uai54d0l2j":"Carry out the full five-step procedure for means and proportions, and write a managerial conclusion.","1ygmyc8dqi9":`> Question for this lesson: **what calculation steps lead from sample data to a business decision?**

After this lesson you can complete a one-sample test and write a conclusion that a manager understands *(CLO1, CLO2, CLO4)*.

## 1. The five-step procedure

1. State $H_0$ and $H_1$, and choose $\\alpha$.
2. Choose a suitable test and check its conditions.
3. Calculate the test statistic.
4. Compare it with the critical value, or compare the p-value with $\\alpha$.
5. Write the conclusion in the language of the original question.

## 2. Choosing the formula

**Mean,** $\\sigma$ **known or a large sample:**

$$z = \\frac{\\bar{x} - \\mu_0}{\\sigma/\\sqrt{n}}$$

**Mean,** $\\sigma$ **unknown and a small sample**, with $n - 1$ degrees of freedom:

$$t = \\frac{\\bar{x} - \\mu_0}{s/\\sqrt{n}}$$

**Proportion:**

$$z = \\frac{\\hat{p} - p_0}{\\sqrt{p_0(1-p_0)/n}}$$

The numerator is always "how far the sample is from the benchmark". The denominator is the standard error. So z or t tells you **how many standard errors** the sample lies from the benchmark.

| Significance level | Two-tailed | One-tailed |
| :---: | :---: | :---: |
| 10% | 1.645 | 1.282 |
| 5% | 1.960 | 1.645 |
| 1% | 2.576 | 2.326 |

> [!EXAMPLE] Example 1: Does the carrier keep its 30-minute promise?
> A sample of 36 orders has $\\bar{x} = 32$ minutes and $s = 6$ minutes. Choose $\\alpha = 5\\%$.
> **Step 1:** $H_0: \\mu \\le 30$; $H_1: \\mu > 30$, a right-tailed test.
> **Step 2:** $n = 36$ is at least 30, so z is a good approximation.
> **Step 3:** $z = (32 - 30)/(6/\\sqrt{36}) = 2/1 = 2.0$.
> **Step 4:** the critical value is 1.645. Because 2.0 is greater than 1.645, reject $H_0$. The p-value is about 0.023, less than 0.05, giving the same conclusion.
> **Step 5:** at the 5% significance level, there is enough evidence that the mean delivery time is longer than 30 minutes.
> **Implication:** the estimated difference is about 2 minutes. Before changing carriers, ask whether 2 minutes really bothers customers, and check the share of very late orders.

## 3. Testing a proportion

> [!EXAMPLE] Example 2: Does the defect rate exceed the permitted level?
> A supplier promises a defect rate of no more than 5%. Of 400 products checked, 28 are defective. Choose $\\alpha = 5\\%$.
> **Step 1:** $H_0: p \\le 0.05$; $H_1: p > 0.05$, right-tailed.
> **Step 2:** $400 \\times 0.05 = 20$ and $400 \\times 0.95 = 380$, both large enough to use z.
> **Step 3:** $\\hat{p} = 28/400 = 0.07$. The standard error is $\\sqrt{0.05 \\times 0.95/400} \\approx 0.0109$. So $z = 0.02/0.0109 \\approx 1.84$.
> **Step 4:** 1.84 is greater than 1.645, so reject $H_0$. The p-value is about 0.033.
> **Step 5:** there is enough evidence that the defect rate exceeds 5%, which gives grounds to ask the supplier for an explanation.
> **If the question were "is the defect rate different from 5%":** a two-tailed test has a critical value of 1.96. Then 1.84 does not exceed it, so you fail to reject. The same data with different questions lead to different conclusions. That is why the hypotheses must be fixed before you see the figures.

## 4. Small samples and the t-test

A packing machine is set to 500 grams. Weighing 16 packs gives $\\bar{x} = 497$ grams and $s = 5$ grams. With $H_1: \\mu \\ne 500$ and $\\alpha = 5\\%$:

$$t = \\frac{497 - 500}{5/\\sqrt{16}} = \\frac{-3}{1.25} = -2.4$$

With 15 degrees of freedom, the two-tailed critical value is 2.131. The absolute value 2.4 is greater than 2.131, so reject $H_0$: the machine is packing away from its setting. This test assumes that weights are approximately normally distributed.

## 5. The link with confidence intervals

A two-tailed test at the 5% level and a 95% confidence interval for a mean always say the same thing: if $\\mu_0$ lies **outside** the confidence interval, reject $H_0$. For the packs, the confidence interval is $497 \\pm 2.131 \\times 1.25$, from 494.3 to 499.7 grams, which does not contain 500.

Report both: the test tells you **whether** there is a difference, and the confidence interval tells you **how large** it is.

## 6. Writing the conclusion

> "In a sample of 400 products, the defect rate is 7%, above the promised 5% (z = 1.84; p = 0.033). We propose holding the next batch for a 100% inspection and asking the supplier to report the cause."

This statement has everything: the sample size, the result, the benchmark, the statistical evidence and the proposed action.

> [!WARNING] Common exam mistakes
> **Using** $\\hat{p}$ **in the denominator when testing a proportion.** Use $p_0$, because we are assuming $H_0$ is true. Only confidence intervals use $\\hat{p}$.
> **Taking the wrong critical value**, 1.96, for a one-tailed test. One tail at the 5% level is 1.645.
> **Writing "accept H0".** The correct wording is "fail to reject H0".

## End-of-chapter self-check

A sample of 49 customers has $\\bar{x} = 104$ and $s = 14$. Test $H_0: \\mu = 100$ against $H_1: \\mu \\ne 100$ at the 5% level.

*Answer: z = (104 − 100)/(14/7) = 2.0. Because 2.0 is greater than 1.96, reject H0: the mean differs from 100. It is very close to the threshold, so state the p-value (about 0.046) as well when reporting.*

---

### Open resources for further reading
- [OpenStax Introductory Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chapter 9 on one-sample tests.`,"7oowi07g9u":"6 quick cards on $H_0/H_1$, Type I/II errors, the p-value rule and the $Z/t$ formulas.",ros7yl6p2c:ke,"14jojc2iu6s":"Always to the null hypothesis $H_0$ ($=, \\le, \\ge$); $H_1$ contains $\\ne, >, <$.",x4xtzoqro3:xe,"1c8p8g062ou":"If $\\text{p-value} \\le \\alpha$ → REJECT $H_0$. If $\\text{p-value} > \\alpha$ → fail to reject $H_0$.","1dhiasf520r":"What is a Type I error ($\\alpha$)?",rvt2q3zct2:Te,"1by30cnpbap":"What is a Type II error ($\\beta$)?","1e1rbag9bdt":"Failing to reject $H_0$ when $H_0$ is actually FALSE (a missed detection / false negative).","1ycmirxck3h":"What is the critical value $z_{\\alpha/2}$ for a two-tailed test at significance level $\\alpha = 5\\%$?","1wkgyce20m0":"$\\pm 1.96$ (reject $H_0$ when $|Z| > 1.96$).",uk1vylgjtb:Se,"2e3zom9l0vb":"It uses $p_0$ (the value under $H_0$): $Z = \\frac{\\hat{p} - p_0}{\\sqrt{p_0(1-p_0)/n}}$.","101otegnkn4":"A written paper of four questions covering data description, estimation, testing and honest reporting.","25827m34fx4":`> **AI use level: AI-0 (no AI).** Do the whole paper yourself. If there is any doubt, you must be able to explain every step of your submission.

## Written practice paper for the final exam (90 minutes • Contributes to CLO1, CLO2, CLO3, CLO4, CLO5)

The syllabus states that the final exam is **written**. This paper helps you practise writing full solutions. Set a timer for 90 minutes; a hand calculator and distribution tables are allowed, software is not. The data in this paper are hypothetical.

**Situation:** a chain of souvenir shops randomly selects 10 invoices from one week, with values (thousand VND): 120, 150, 180, 160, 140, 200, 170, 150, 130, 400.

**Question 1 (3 points).**
- State the measurement scale of: invoice value, payment method, satisfaction from 1 to 5.
- Calculate the mean, median and sample standard deviation of the invoice values.
- How does the invoice of 400 affect these three figures? Which one should describe a "typical invoice"?

**Question 2 (2.5 points).** Another sample of 64 invoices has a mean of 172 and a standard deviation of 40 thousand VND.
- Build a 95% confidence interval for the mean value of all invoices.
- Explain this interval in words to the shop owner, without technical terms.

**Question 3 (3 points).** The manager says the chain's mean invoice value is 160 thousand VND. Using the sample in Question 2 at the 5% significance level:
- Write the null hypothesis and a two-sided alternative.
- Calculate the test statistic and draw a conclusion.
- Describe a Type I error in this situation in words.

**Question 4 (1.5 points).** The manager asks you to drop invoices below 150 thousand VND from the sample "so the report looks better". How do you respond? State the effect on the results and how to report honestly.

## Submission requirements

Write the formula, the substituted numbers, the result with its unit and **one concluding sentence** for each part. Submit photos of your handwritten paper, or a Google Doc that anyone with the link can view.`,"1tistlj0cqm":"Check how to state hypotheses, the two types of error, p-values and one-sample tests.","1rjnweumscc":"In hypothesis testing, where does the equals sign always belong?","2380206lm7x":"Both $H_0$ and $H_1$","1ljhepyvqz1":"The null hypothesis $H_0$",m03w9v55tu:qe,"1toelan02vo":"It depends on the chosen significance level","1w9lgy1hwx9":"The null hypothesis describes the default state and always contains an equality: equal to, not greater than or not less than.",ne1nrzm5eo:Ae,kwnla8pk8g:Ce,"27gpxtqp3qm":"The probability that $H_0$ is true is 3%","1ju6h4n8gjl":"The difference from the benchmark is 3%",rzhsp1entb:ze,"20dqtyvtrzn":"The p-value is calculated assuming $H_0$ is true. It is not the probability of the hypothesis itself, nor does it measure the size of the difference.","1lqlpzcx8x5":`A factory's true defect rate is 8%, above the permitted 5%. The test result is "fail to reject $H_0: p \\le 0.05$". What has happened?`,"5yyzjl1wqm":"The significance level was set too high","1o0owqssd30":"A Type II error","1py6qgn8zkn":"A Type I error","2n1a2vlk7r":"No error at all","7pjezyeunt":"$H_0$ is actually false but was not rejected, so it was missed. That is a Type II error.",itzgd3c03o:Ie,"15g8gzi1d4f":"$z = 1.5$, conclude that viewing time has increased",c5tsm1326i:Ne,u5469vlmh1:Ee,"557f2ucitj":"$z = 0.19$, not enough evidence that viewing time has increased",ncjmufqz17:_e,"2at9ba3kfzx":"A supplier promises that at least 90% of orders arrive on time. Of 100 orders checked, 84 were on time. What does a left-tailed test at the 5% level (critical value −1.645) show?",z056vn7n5d:Oe,"1n7bnwnkoc2":"$z = -0.06$, not enough evidence","2apiuw7wcfc":"$z = 2.0$, the on-time rate is higher than promised",iu1nyb86kp:je,b7f3fqk4i0:De,"1jofc68paxn":"A team runs 20 tests at the 5% level and only one gives a p-value below 0.05. Which way of reporting is honest?","1rar79t6tjb":"Report all 20 tests and mention that this result may be due to chance","1u4pbmdgwu7":"Change the significance level to 10% to get more results","1h3bd657b79":"Drop observations until more tests become significant","1xqclbb2q0w":"Report only the significant test","299yxf077ge":"With 20 tests at the 5% level, it is normal to find about one significant result by chance. Hiding the other tests is p-hacking.","2ebrsdlqext":"A timed comprehensive quiz aligned with the Business Statistics Syllabus 075456.","2h034u8oz9":'[C1] Which scale does the variable "Phone brand in use (Apple, Samsung, Xiaomi...)" belong to?',"1eel6yxp1p9":"Interval",euxh29mps1:We,oce8zas10z:He,epon2mgmnb:Le,"22o7nfjo9n9":"It only classifies by name, with no order → a nominal scale.","1kg4xji8npq":"[C2] A supermarket chain has 50 branches nationwide; the research team randomly selects 5 branches and interviews ALL the staff at those 5 branches. This is:","1zb9pudhi9i":"Convenience sampling","1qdjnl91npr":"Systematic sampling","291sxk5fqov":"Each branch is 1 cluster; randomly choosing a few clusters and surveying everyone inside is cluster sampling.","2bffr8rw5o4":"[C3] For a dataset of $n = 64$ observations, the number of classes $k$ suggested by Sturges' rule ($1 + 3.322\\log_{10}n$) is closest to:","25xftxf956l":"7 classes",gal4qn29u3:Ve,"1jznd20uomu":"15 classes","26du1jrnb9q":"20 classes","19wv8vx9f5h":"$k \\approx 1 + 3.322 \\times 1.806 = 7$ classes.","1juh058hq7g":"[C4] When a dataset is strongly skewed right (many extremely large values in the right tail), the relationship between the mean and the median is usually:","19aeglgw1ow":"The extremely large values on the right pull the mean above the median.",x9v3bahwum:Re,"14acn0ny9h7":"[C5] The 95% confidence interval for customers' mean monthly spending is $[3.2 ; 3.8]$ million VND. The point estimate $\\bar{x}$ and the margin of error $ME$ are, respectively:","1e9fy141bhk":"$\\bar{x} = 3.5$ million and $ME = 0.6$ million","1sw87lytfhs":"$\\bar{x} = 3.5$ million and $ME = 0.3$ million","1h98oj6z3sh":"$\\bar{x} = 3.2$ million and $ME = 0.6$ million","732avy6spr":"$\\bar{x} = 3.8$ million and $ME = 0.3$ million",qi379ug4eq:Pe,"1bqr2umd8w7":"The binomial distribution","1gin7cmdot4":"The standard normal distribution $Z$",cz1x6sol1f:Me,maw6aioh41:Be,ujje0ij2zl:Fe,"1iv6ot90hdw":"[C6] In a hypothesis test, if $\\text{p-value} = 0.018$ and the significance level is $\\alpha = 0.05$, the correct conclusion is:","27rd70ms6la":"Fail to reject $H_0$","2frud66w6c2":"$H_0$ has been proved completely true",l9bevegcgf:Qe,"6xcqm3i1vn":"$\\alpha$ must be raised to 10%",e2vmfa4x4n:Ge,i6csnnispt:Ye,"1sj3y2hezd7":"A Type II error ($\\beta$)","1jhhqcgz31d":"A rounding error",rpcte4678l:Ue,"11v4g02aydu":"No error at all","1i5rldhesc2":"Rejecting $H_0$ when $H_0$ is actually true is a Type I error.",m87g5oq80l:Xe,"53yzgaca68":"$H_0: \\mu \\ne 500$ and $H_1: \\mu = 500$","2g3eq6hfzbo":"$H_0: \\mu = 500$ and $H_1: \\mu \\ne 500$ (two-tailed test)","1e6w0jpzxk9":"$H_0: \\mu = 500$ and $H_1: \\mu > 500$","1mvr8k0l691":"$H_0: \\bar{x} = 500$ and $H_1: \\bar{x} \\ne 500$",m4bmvwb9ke:Ze,"2c8ykvm4669":"[C6] Test $H_0: \\mu = 100$ with a sample of $n = 49$, $\\bar{x} = 104$, $s = 14$. The test statistic $Z$ is:","1i5evjli7rr":"[C6] In a one-sample proportion test, a business claims that its defect rate is $p_0 = 0.05$. A survey of $n = 400$ products finds 28 defective ($\\hat{p} = 0.07$). At significance level $\\alpha = 5\\%$ (two-tailed, $z_{\\alpha/2} = 1.96$), the value of $Z$ is approximately:","1rfkyx66vt8":"+2.50 (reject $H_0$)","1bi648gw2eg":"+0.02 (fail to reject $H_0$)","1ei7vqc950x":"+3.10 (reject $H_0$)","1xensyom0ho":"+1.84 (fail to reject $H_0$)",zyyez0gnkz:Je,"12iike5495s":"1,331/1,000 = 1.331, and the cube root of 1.331 is 1.1. So the average growth is 10% a year. The answer 11.03% comes from dividing 33.1% evenly by 3.",nb71ncllsw:Ke,"1kdzztspx00":"It rose 0.5% relative to the old level",txwn25romv:et,iktkmtthiw:tt,"1wrxhzm9j5y":"It rose 25 percentage points","16x90dtcg4y":"The difference between the two rates is 0.5 percentage points. Relative to the old level of 2.0%, the increase is 0.5/2.0 = 25%.","26l7cvrhwu2":"[C2] You use figures from the National Statistics Office in an essay. Which practice is correct?","1r6ov5e8dd4":"Give the name of the agency, the report title, the year and the link, and state the scope of the figures correctly","140d9sc59ft":'Just write "source: Internet"',"1jq4zdh0kg5":"No source is needed because the figures are public","149cw59s26u":"A general source at the end is enough, without showing which figures it covers","1fqzmiinnae":"Public figures still need a full citation so that readers can check them, and must be used with the right scope and year.",icu3im5sz:at,"20pdj3slvnv":"Keep them, because 8 questionnaires make little difference","28cvs1qzyx4":"Remove these 8, state the remaining sample size and tell the team why","1k6w81mzujt":"Remove the 8 but still report the old sample size","1s3log8ngox":"Keep them but edit the answers so that they look different","1c69genm6jj":"Self-filled questionnaires are fabricated data. They must be removed and the true remaining sample size reported, even if the results look worse."};export{re as adjb4nfdw4,De as b7f3fqk4i0,fe as bcqd2efp1x,Ne as c5tsm1326i,_ as cf5pwxv0ga,E as csk1co0ctt,Me as cz1x6sol1f,A as d7lexe3ane,O as dedah05sos,st as default,z as dytio9laag,y as e18irxwj3v,Ge as e2vmfa4x4n,F as eilam9qxg9,J as eosdwcoon3,Le as epon2mgmnb,V as etcn6eab1r,We as euxh29mps1,ce as eykqn11jrj,c as fdb2duh24a,Ve as gal4qn29u3,k as gju8i35lz1,ge as hle8yw38h1,s as hsd6531ew5,Ye as i6csnnispt,r as ictthnvk4y,at as icu3im5sz,tt as iktkmtthiw,Ie as itzgd3c03o,je as iu1nyb86kp,W as ix27jkiyxs,j as iz0kbwlb2o,C as j88ypk55hx,le as j8ejcda74d,Q as jnzs4kgemx,q as jwv25bofjc,P as k5nb9r1422,N as k8buronqa6,D as kd78eagv2s,t as krmmdi2lb8,Ce as kwnla8pk8g,v as kyv930a4ou,pe as l484l9ky8o,Qe as l9bevegcgf,ne as lbncbs3hk3,he as luhtyj7nyj,$e as lv3h13oqu8,qe as m03w9v55tu,Ze as m4bmvwb9ke,Xe as m87g5oq80l,Be as maw6aioh41,ie as mhppklj6v4,ye as mk8ks6vdt0,$ as n1v7iwb784,Ke as nb71ncllsw,h as nc0dqtu9rb,_e as ncjmufqz17,Ae as ne1nrzm5eo,I as nk8w5wm0x3,He as oce8zas10z,we as oe7dy06lum,oe as oopn3vgtl8,u as orbwpzub6d,H as pbfe2q1ov4,w as pw4z2vqpp7,Pe as qi379ug4eq,i as qq3grrfhjr,T as qs0t0f7e7r,U as qsu2pebbps,d as qv1ga6kda7,n as r908sh7cme,f as rbfy6xu82f,G as rfe24w2jjw,e as rkqvp4i95j,S as rl7axhv7f0,ke as ros7yl6p2c,Ue as rpcte4678l,te as rq4a9ij4yf,g as rq8phr8fe2,Te as rvt2q3zct2,X as rw0m6tx0a4,L as rw7edz6bjt,ze as rzhsp1entb,me as sz990ssf0m,m as toulf2yycb,et as txwn25romv,Ee as u5469vlmh1,Fe as ujje0ij2zl,Se as uk1vylgjtb,ae as usbgz5r0sm,l as ut2xklt7ml,K as uy8nqyk6x2,R as v5ixz68uvu,o as vb1zn5q6hf,nt as vji03ouh1i,p as vlx5ecmry8,M as vp6b0tii6s,b as vu1y5b2wd3,ue as wewpvgoyx0,xe as x4xtzoqro3,Re as x9v3bahwum,Y as xb0uhp3jxx,de as y5j1idg45e,ee as yhzm334fjg,x as yk22num7a2,se as yxg4rsks7s,Oe as z056vn7n5d,be as z6suv6jyes,Z as zel220r0sr,a as zhdyiuqnd,B as zj70n8sxjc,ve as zk7y8hqt9a,Je as zyyez0gnkz};

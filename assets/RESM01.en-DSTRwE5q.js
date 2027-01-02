const e="Weeks 4 and 10 • 30 hours • CLO1–CLO6",t="Welcome to the Free Open Course: Business Research Methods (077317)!",n="The course follows the VNEconomics LMS v2.2 standard and syllabus 077317 (4 credits, 9 chapters). Start with the Overview and Chapter 1!",a="How to self-study for 200 hours under syllabus 077317, with 9 chapters and SPSS practice.",s="Find problems in practice and theory, identify gaps and evaluate them with FINER.",o=`> Question for this lesson: **Hanoi is coded 1, Ho Chi Minh City 2 and Da Nang 3. What does a mean of 1.8 tell us?**

After this lesson you can identify the population, sample, variables and scales, and draw up a codebook for a survey *(CLO2, CLO3)*.

## 1. Four basic concepts

| Concept | Meaning | In a topic about the canteen |
| :--- | :--- | :--- |
| Population | Everyone we want to conclude about | All students currently at the university |
| Sample | The part surveyed | 200 students who responded |
| Observation | One unit in the data | One student, one row |
| Characteristic (variable) | A recorded feature | Gender, number of meals per week |

A **parameter** describes the population, for example $\\mu$. A **statistic** describes the sample, for example $\\bar{x}$. We use statistics to estimate parameters.

Two groups of tools:

- **Descriptive statistics:** summarise the data at hand.
- **Inferential statistics:** use the sample to conclude about the population, with a degree of uncertainty.

## 2. Four measurement scales

- **Nominal:** only classifies. For example province, gender.
- **Ordinal:** has an order, with unequal distances. For example customer tier.
- **Interval:** equal distances, with a conventional zero. For example temperature in degrees C.
- **Ratio:** has a true zero. For example revenue, number of orders.

Strictly speaking, the Likert scale is ordinal. When several questions measuring the same concept are summed or averaged, researchers usually treat the result as an interval scale.

The answer to the opening question: a mean of 1.8 for city codes **means nothing**. The software still calculates it, because it does not know that 1, 2 and 3 are only labels.

> [!EXAMPLE] Example 1: Choosing a scale according to the goal
> We want to know how much customers spend on coffee.
> **Asking "Do you often buy coffee? Yes / No":** nominal, only a proportion can be calculated.
> **Asking "Each week you spend: under 50 / 50–100 / over 100 thousand":** ordinal, an exact mean cannot be calculated.
> **Asking "How many thousand VND did you spend on coffee last week?":** ratio, so means, correlation and regression are possible.
> **Principle:** data collected in more detail can be grouped later. The reverse is not possible.
> **Exception:** income is a sensitive question; asking in ranges makes more people willing to answer.

## 3. Coding variables and entering data

A **codebook** records the variable name, question, values, labels and type of scale. Make it **before** the survey.

> [!EXAMPLE] Example 2: A codebook for four questions
> **gioitinh (gender):** 1 is male, 2 is female, 3 is other. Nominal.
> **namhoc (year of study):** 1 to 4. Ordinal.
> **solan (times):** number of canteen meals last week, enter the number. Ratio.
> **HL1 to HL3:** three statements about satisfaction, 1 is strongly disagree, 5 is strongly agree.
> **Missing values:** enter 99 and **declare** it in the Missing column of SPSS.
> **If you forget to declare it:** three people who answer 4, 5, 3 and one who leaves it blank (99) give a mean of 27.75 instead of 4.

In the data table: each row is one person, each column is one variable; do not merge cells and do not write text in a numeric column.

> [!TIP] Vietnam in focus: a very small sample speaks for the whole country
> The 2025 Household Living Standards Survey of the National Statistics Office collected data from 46,995 households and reported an average income of 6.0 million VND per person per month.
> Identify for yourself: the population is all households in the country, the sample is 46,995 households, the unit of observation is the household, the characteristic is income, on a ratio scale. The figure 6.0 is a **statistic** used to estimate a **parameter**.
> Source: [National Statistics Office, 2025 Household Living Standards Survey (in Vietnamese)](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).

> [!WARNING] Common exam mistakes
> **Swapping deduction and induction.** Deduction goes from theory to data.
> **Calculating a mean for a nominal variable.** Use frequencies and percentages.
> **Confusing parameters with statistics.** Parameters belong to the population, statistics to the sample.

## End-of-chapter self-check

Which scales do "a shop's star rating" and "number of orders last month" use?

*Answer: ordinal and ratio.*

---

### Open resources for further reading
- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), chapters 1 and 2.
- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chapter 1.`,i="What sequence does Deductive research follow?",r="Existing theory → Research hypotheses → Data collection → Testing (accept or reject the hypotheses).",h="Observation of specific reality → Recognition of a pattern → Generalisation to build a new theory.",l="When you need both qualitative exploration (adjusting the model/scales to the local context) and quantitative testing on a large sample.",c="A study starts from TAM (Technology Acceptance Model), sets 4 hypotheses and then surveys 300 e-wallet users to test them. Which approach is this?",d="Deductive",u="Interpretivism",p="Suitable for exploring new phenomena and adjusting scales",m="Mixed Methods (qualitative supports quantitative)",f="Getting rich from livestream selling on social media.",g="E-commerce in Vietnam today.",y="Why do users like shopping online?",b="A good research problem must be specific about variables (factors → intention to continue using), population (students) and scope (Ho Chi Minh City), and must be testable.",w="The attractiveness of the paper's title",v="No student at the university has done this topic yet",k="Cash on delivery may reduce risk, which may change the role of trust",x="A context gap needs a theoretical reason why the result may differ. The fact that nobody at the university has done it is not persuasive enough.",A="The mean of the branch codes",T="The standard deviation of the branch codes",q="The sum of branch code and revenue",S="The branch code is on a nominal scale, so it is used only for grouping. Revenue is on a ratio scale, so a mean can be calculated for each group.",C="What is a Sampling Frame?",$="What is the core condition of Probability Sampling?",E="Tests classifying data, probability/non-probability sampling techniques and a stratified sampling exercise.",I="Which of the following techniques belongs to Probability Sampling?",W="Snowball sampling",j="To survey $n = 200$ employees from a list of $N = 2{,}000$ people, the researcher randomly chooses person number 7 and then takes numbers 17, 27, 37... Which technique is this?",z="Number of customers in Hanoi = $250 \\times 40\\% = 100$ people.",R="You want to interview Chief Digital Officers (CDOs), who are very hard to reach, by asking one CDO to introduce other colleagues. Which technique should you use?",P="Geographical cluster sampling",L="It takes a lot of time to build a sampling frame",O="A high risk of sampling bias, so results are hard to generalise to the whole population",F="The results have no value at all because the selection was not random",M="A convenience sample is still useful, but its limits must be stated. A sample size of 385 implies representativeness only when the sample is chosen at random.",D="Learn the structure of a proposal and write a review with a synthesis matrix.",N="Control variable",V="Moderating variable (Moderator)",H="Which way of writing a Literature Review is rated most highly from a scientific point of view?",B="Copying the Abstracts of 10 earlier papers word for word",X="Citing only introductory textbooks and social media posts",_="Summarising each paper in turn in alphabetical order of the authors' names",Q="A good literature review must synthesise by theme/concept and be critical in order to highlight the research gap.",G="The results of an actual regression run on the collected dataset",Y="A proposal is written BEFORE data collection, so there are no actual regression results yet (that part belongs to the final research Report).",U="Because the scales have been tested for reliability and construct validity, which makes the study more scientific and the results easier to compare",K="Because they are always shorter and need no translation into Vietnamese",Z="Loyalty is a mediating variable between promotions and purchase intention",J='A proposal has the question "Does income affect purchase intention?" but the questionnaire has no question about income. What is this error and how should it be handled?',ee="A sampling error; more responses are needed",te="Rich content",ne="Visual quality",ae="Leads into the problem and argues persuasively.",se="Keeps to time and adapts to the situation.",oe="Teamwork",ie=`> Question for this lesson: **how many responses are enough? Why is the answer "385" not always right?**

After this lesson you can calculate a sample size for the purpose of the analysis and choose a way to collect data *(CLO2, CLO3)*.

## 1. Define the population first

State all three points: **who, where, when**. For example: "Full-time university students in Ho Chi Minh City who bought something through a livestream in the last three months". This sentence also gives you the **screening question** at the start of the questionnaire.

## 2. Three ways to calculate the sample size

**Way 1, estimating a proportion when the population size is unknown** (Cochran):

$$n = \\frac{Z^2 \\, p(1-p)}{e^2}$$

With 95% confidence ($Z = 1.96$), $p = 0.5$ and error $e = 5\\%$, we get 384.16, rounded **up** to 385.

**Way 2, when the population size is known** (Yamane):

$$n = \\frac{N}{1 + N e^2}$$

**Way 3, according to the analysis:** EFA needs at least 5 observations per measured variable and at least 100 in total. Regression should have at least $50 + 8m$, where $m$ is the number of independent variables.

> [!EXAMPLE] Example 1: One topic, four numbers
> A faculty has 2,400 students. The model has 4 independent variables and 24 Likert items in total.
> **Yamane:** $2\\,400/(1 + 2\\,400 \\times 0.0025) = 2\\,400/7 \\approx 343$.
> **EFA:** $24 \\times 5 = 120$.
> **Regression:** $50 + 8 \\times 4 = 82$.
> **If the goal is to describe a proportion in the faculty** with random sampling: 343 are needed.
> **If the goal is to test the model:** 120 is the minimum. It is better to have 200 or more, because the minimum gives less stable results.
> **Allowance:** if you expect 15% faulty responses, collect $200/0.85 \\approx 236$ responses.

That is the answer to the opening question. The number 385 goes with the purpose of **estimating a proportion** and with **random sampling**. Quoting it for a convenience sample does not make the sample more representative.

## 3. Qualitative and quantitative fieldwork

| | Qualitative | Quantitative |
| :--- | :--- | :--- |
| Tool | Open interview guide | Standardised questionnaire |
| Number of people | Until information is saturated | Calculated beforehand |
| Interviewer | Flexible, digs deeper | Asks everyone the same way |
| Product | Themes, quotations | Tables of figures, tests |

**Saturation** means that further interviews bring no new ideas.

> [!EXAMPLE] Example 2: Analysing five interview answers
> **Question:** "Tell me about the last time you regretted buying something through a livestream."
> **Person 1:** "The seller was counting down, so I just clicked." **Code:** time pressure.
> **Person 2:** "The shirt was thinner than I thought." **Code:** insufficient description.
> **Person 3:** "My friend bought it, so I did too." **Code:** social influence.
> **Person 4:** "Only 5 left, I was afraid they would run out." **Code:** scarcity pressure.
> **Person 5:** "The colour on screen was completely different." **Code:** insufficient description.
> **Grouping into themes:** pressure (1, 4), product information (2, 5), social (3).
> **Next step:** the three themes become three independent variables in the model. Do not write "40% of customers feel pressure", because a qualitative sample is not used to calculate proportions.

## 4. Forms of quantitative data collection

- **Online:** fast and cheap, but misses people who rarely use the internet.
- **Face to face:** high response rate, laborious, and respondents tend to say what "pleases" the interviewer.
- **Telephone:** must be short.
- **Experiment:** groups are divided at random.

## Check yourself before the next lesson

A model has 6 independent variables and 32 Likert items. What are the minimum samples for EFA and for regression? Which number do you choose?

*Answer: 160 and 98. Choose the larger number, 160, then add an allowance.*`,re="n = Z²·p(1-p) / e². With 95% confidence (Z = 1.96), p = 0.5, e = 0.05 → n ≈ 385.",he="What is the minimum sample size rule for EFA by Hair et al.?",le="How do Interval and Ratio scales differ?",ce="Both have equal distances, but a Ratio scale has an absolute zero (e.g. revenue of 0 VND = no revenue), while an Interval scale (Likert, degrees C) has no absolute zero.",de='What is a "Double-barreled question"?',ue='Asking about 2 different things in the same question (e.g. "Low price and fast delivery?"), so respondents do not know which one to score.',pe="Tests calculating sample size, distinguishing the 4 scales, recognising questionnaire errors and survey ethics.",me='Which type of scale does the variable "The e-commerce platform you use most often (1: Shopee, 2: TikTok Shop, 3: Lazada)" use?',fe="Ratio scale",ge="The numbers 1, 2, 3 are only labels for classification and do not mean larger or smaller → Nominal scale.",ye="Double-barreled question",be="Which principle of research ethics is violated by duplicating 50 responses on your own to reach the sample size $n = 200$?",we="Respect for privacy",ve="Drop the 12 responses and not mention it",ke="Understand scale reliability and validity; read the Cronbach's Alpha table and EFA results.",xe=`> Question for this lesson: **a pair of scales always shows exactly 2 kg too much. Is it reliable or not?**

After this lesson you can test the reliability of a scale, read EFA results and give reasons for keeping or dropping a variable *(CLO2, CLO3)*.

## 1. Reliability and validity

- **Reliability:** do repeated measurements give consistent results?
- **Validity:** does it measure what it should measure?

The scales in the opening question are very **reliable** but **not valid**, because they are consistently wrong. Reliability is necessary but not sufficient.

Validity includes **content validity** (the items cover the concept), **convergent** validity (items of the same concept go together) and **discriminant** validity (items of different concepts separate).

## 2. Cronbach’s Alpha

$$\\alpha = \\frac{k}{k-1}\\left(1 - \\frac{\\sum s_i^2}{s_T^2}\\right)$$

$k$ is the number of items, $s_i^2$ the variance of each item and $s_T^2$ the variance of the total score.

> [!EXAMPLE] Example 1: Calculating by hand in order to understand
> A satisfaction scale has 3 items with variances 0.8, 0.9 and 1.0. The variance of the total score is 6.0.
> **Sum of the item variances:** 2.7.
> **Alpha:** $\\dfrac{3}{2} \\times \\left(1 - \\dfrac{2.7}{6.0}\\right) = 1.5 \\times 0.55 = 0.825$.
> **Intuition:** if the three items were unrelated, the variance of the total would be only 2.7 and alpha would be 0. The total variance is much larger because the items **rise and fall together**.

**Reading it in SPSS** (*Analyze, Scale, Reliability Analysis*):

- Alpha of **0.7** or more is satisfactory; from 0.6 may be accepted in exploratory research.
- The **corrected item-total correlation** should be **0.3** or more.
- Alpha above 0.95 may be a sign that the items almost repeat each other.

**Do not delete a variable just because alpha rises by 0.01.** Before dropping it, reread its content. If the item measures an important aspect, dropping it lowers content validity. Alpha is calculated **separately for each concept**, not for the whole questionnaire.

## 3. Exploratory factor analysis

**EFA** finds how many groups the items form by themselves and whether this matches the design.

| Measure | Common threshold | Meaning |
| :--- | :--- | :--- |
| KMO | From 0.5, good above 0.7 | Whether the data suit EFA |
| Bartlett | Sig. below 0.05 | The variables are correlated |
| Eigenvalue | From 1 | Number of factors kept |
| Total variance explained | From 50% | How much information the factors keep |
| Factor loading | From 0.5 | Which factor an item belongs to |

**Rotation:** *Varimax* assumes that factors are uncorrelated. *Promax* allows correlation, which usually suits behavioural concepts better. Thresholds are guidelines, not laws. When you cite one, give the source of the threshold you use.

> [!EXAMPLE] Example 2: Deciding from the rotated matrix
> **Data:** 214 responses, KMO 0.83, Bartlett Sig. below 0.001, 3 factors, variance explained 64%.
> **AL1, AL2, AL3** load on factor 1: 0.78; 0.81; 0.74. Good.
> **MT1, MT2, MT3** load on factor 2: 0.80; 0.76; 0.72. Good.
> **MT4** loads 0.48 on factor 1 and 0.51 on factor 2: **cross-loading**, with a difference of only 0.03.
> **Rereading MT4:** "The seller spoke too fast, so I could not grasp the product." This item is about both description and pressure.
> **Decision:** drop MT4, because its **content** and the figures point in the same direction. Run EFA and Alpha again.
> **Drop only one variable at a time,** because the results for the other variables change with it.

After EFA, create a **composite variable** as the mean of the items in each factor for use in regression. When the model is more complex, confirmatory factor analysis (CFA) and structural equation modelling (SEM) are used with software such as AMOS.

> [!WARNING] Common mistakes when running SPSS
> **Running one Alpha for all the items in the questionnaire.** It must be run separately for each concept.
> **Forgetting to reverse the reverse-worded items.** A negative item-total correlation is the clearest sign.
> **Using EFA to "prove" a causal relationship.** EFA only groups items.

## End-of-chapter self-check

A scale has 4 items, the sum of item variances is 3.6 and the variance of the total score is 9.0. What is alpha, and is it satisfactory?

*Answer: 4/3 × (1 − 0.4) = 0.8. Satisfactory.*

---

### Open resources for further reading
- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), the chapter on scale reliability and validity.
- [LibreTexts Statistics](https://stats.libretexts.org/), the part on descriptive statistics.`,Ae="What are the acceptance thresholds for Cronbach’s Alpha & Corrected Item-Total Correlation?",Te="How do you handle a Reverse-coded item on a 5-point Likert scale?",qe="Keep it because 0.18 > 0",Se="A variable with a corrected item-total correlation < 0.30 does not contribute to scale reliability; remove it and run the test again.",Ce="The data are very suitable for EFA and the observed variables are correlated at a statistically significant level",$e="A respondent chooses level `2` for a negatively worded item on a 5-point Likert scale. After *Reverse coding*, what is the new value?",Ee="Formula for reversing a 5-point scale: $6 - 2 = 4$.",Ie="Observed variable `QT3` loads on both Factor 1 (`0.54`) and Factor 2 (`0.51`). What is the problem?",We="A nominal scale should be used instead",je="Very good discriminant validity",ze="Drop NT4 because Alpha rises",Re="Double the score of NT4",Pe='The items "I trust the seller" and "I doubt the seller" are in the same trust scale. Alpha comes out negative. The most likely cause and remedy are:',Le="SPSS has an error; re-enter all the data",Oe=`> Question for this lesson: **does "statistically significant" mean "important"?**

After this lesson you can read Model Summary, ANOVA and Coefficients and draw properly measured conclusions about hypotheses *(CLO2, CLO3, CLO5)*.

## 1. Three SPSS tables

Go to *Analyze, Regression, Linear*. SPSS returns:

- **Model Summary:** $R^2$, adjusted $R^2$.
- **ANOVA:** the F test for the whole model.
- **Coefficients:** each coefficient, standard error, t, Sig., Beta.

Reading order: ANOVA first (is the model usable), Model Summary (how much it explains), then Coefficients.

## 2. The F test and R squared

**F** tests the null hypothesis that all slope coefficients equal 0. A Sig. below 0.05 means that at least one variable is significant.

$R^2$ is the share of the variation in Y explained by the model. Adding any variable never lowers $R^2$, so use **adjusted** $R^2$ when comparing models. In behavioural research, $R^2$ of about 0.3 to 0.5 is very common. A low $R^2$ does not make a model useless, and a high $R^2$ does not prove causation.

## 3. The t test for each coefficient

$$t = \\frac{b_j}{SE(b_j)}$$

Null hypothesis: $\\beta_j = 0$. Sig. (the *p-value*) is the probability of getting a result at least this extreme **if** the null hypothesis is true. It is **not** the probability that the null hypothesis is true.

> [!EXAMPLE] Example 1: All the tests by hand
> Continue with the five weeks of advertising in Lesson 6.1: $b_1 = 2.8$.
> **Total variation:** $SST = 25 + 9 + 0 + 1 + 49 = 84$. **Explained part:** $SSR = 2.8 \\times 28 = 78.4$. **Residual part:** 5.6.
> **R squared:** $78.4/84 \\approx 0.933$. **Adjusted:** $1 - 0.0667 \\times 4/3 \\approx 0.911$.
> **Standard error:** $\\sqrt{(5.6/3)/10} \\approx 0.432$.
> **t value:** $2.8/0.432 \\approx 6.48$. With 3 degrees of freedom, Sig. is about 0.007.
> **95% confidence interval:** $2.8 \\pm 3.182 \\times 0.432$, that is from 1.43 to 4.17.
> **Reading:** a positive, statistically significant effect. But the confidence interval is very wide because there are only 5 observations.

## 4. Conclusions about hypotheses

A hypothesis is **supported** when Sig. is below the significance level **and** the sign matches the prediction. Write "the data support H1" rather than "H1 is proved true". When Sig. is above 0.05, there is "not enough evidence"; it is not "proved that X has no effect". The sample may be too small.

**In what order should you report?** State whether the model is significant, how much it explains, then go through each hypothesis in the numbering set in chapter 2. For each hypothesis give the coefficient, the p value and one sentence of interpretation in plain words. A reader who has not studied statistics must still understand that sentence.

**To compare the strength of effects** between variables with different units, use the **standardised coefficient Beta** and compare absolute values.

> [!EXAMPLE] Example 2: Statistically significant but small
> A survey of 20,000 customers. Reminder emails raise spending by 1,200 VND a month, with Sig. equal to 0.001.
> **Statistically:** almost certainly different from 0, because the sample is very large.
> **For the business:** sending costs 1,500 VND per customer per month. A loss.
> **The opposite case:** in a survey of 40 customers, personal advice raises spending by 180 thousand VND, with Sig. equal to 0.09.
> **Conclusion:** it does not reach the 5% level, but the effect is large enough to be worth further study with a larger sample.
> **Always report both:** significance and size.

The answer to the opening question: **no**. Statistical significance is about whether a result may be due to chance. Importance is about size and context.

> [!WARNING] Common exam mistakes
> **Using unstandardised coefficients to rank effects** when variables have different units.
> **Writing Sig. = 0.000 as "equal to 0".** SPSS rounds. Write p less than 0.001.
> **Ignoring the sign of the coefficient.** If Sig. is small but the sign is opposite, the hypothesis is not supported.

## End-of-chapter self-check

The coefficient is −0.24, the standard error 0.08, the hypothesis predicts a negative effect and the sample is 200. Calculate t and conclude at the 5% level.

*Answer: t = −3.0; the absolute value exceeds 1.97, so it is significant; the negative sign matches the prediction and the data support the hypothesis.*

---

### Open resources for further reading
- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), the chapter on regression and correlation.`,Fe="The independent variables in the model explain 62.5% of the variation in the dependent variable; the remaining 37.5% comes from variables outside the model and random error.",Me="When Sig. (p-value) < 0.05 and the sign of the regression coefficient (+ or −) matches the direction in the proposed hypothesis.",De="By how many units Y changes on average when X rises by one unit while the other variables stay the same.",Ne="How many dummy variables does a nominal variable with 4 groups need?",Ve="In the Model Summary table of SPSS, why should Adjusted $R^2$ be reported rather than only $R^2$ when running multiple regression?",He="Because Adjusted R² is always larger than R²",Be="Regression results for 3 variables all have `Sig. < 0.01`: $X_1 (\\beta^* = 0.35)$, $X_2 (\\beta^* = -0.48)$, $X_3 (\\beta^* = 0.22)$. Which variable has the strongest effect on $Y$?",Xe='Sig. = 0.004 < 0.05 and the negative sign matches the "negative effect" predicted by $H_2$ → Accept $H_2$.',_e="54 million VND",Qe="22 million VND",Ge="42 million VND",Ye="The main hypothesis has Sig. = 0.21 with a sample of 90 people. Which way of writing the conclusion is honest and accurate?",Ue="Remove this hypothesis from the report",Ke="It is proved that the two variables are unrelated",Ze="t = 0.9, so it is not statistically significant",Je="t = 1.25, so it is not statistically significant",et="t = 1.25, so it is statistically significant",tt="Distinguish flow series from point-in-time series, calculate average levels and recognise the traps of time data.",nt=`> Question for this lesson: **if you add up the account balances at the end of 12 months, do you get "the total money for the year"?**

After this lesson you can classify time series, calculate the right average and know when to be careful with regression *(CLO2, CLO3, CLO6)*.

## 1. Two types of series

A **time series** is the values of an indicator arranged in time.

| | Flow (period) series | Stock (point-in-time) series |
| :--- | :--- | :--- |
| Meaning | Result over a **period** of time | State at a **point** in time |
| Adding up | Meaningful | Not meaningful |
| Example | Monthly revenue, orders per week | Inventory at the end of the month, number of staff on 01/01 |

The answer to the opening question: balances form a **point-in-time** series, so adding them is meaningless. 10 million VND lying still all year does not become 120 million.

## 2. The average level

**Flow series:** the ordinary arithmetic mean.

**Point-in-time series with equal intervals:** the first and last values count only half.

$$\\bar{y} = \\frac{\\frac{y_1}{2} + y_2 + \\dots + y_{n-1} + \\frac{y_n}{2}}{n - 1}$$

**Unequal intervals:** take a weighted mean, with the number of days at each level as weights.

> [!EXAMPLE] Example 1: Average inventory in the first quarter
> **Inventory** is 200 boxes on 01/01, 240 on 01/02, 220 on 01/03 and 260 on 01/04.
> **Calculation:** $(100 + 240 + 220 + 130)/3 = 690/3 = 230$ boxes.
> **If you add the four numbers and divide by four:** 230. This time the results agree by chance.
> **Try changing the last number to 320:** the correct formula gives $(100 + 240 + 220 + 160)/3 = 240$, dividing by four gives 245.
> **Why count half:** 01/01 represents only the first half of month 1, and 01/04 represents the second half of month 3.

## 3. Increase and decrease over time

- **Absolute increase:** $y_t - y_{t-1}$.
- **Growth rate:** $(y_t - y_{t-1})/y_{t-1}$.
- **Average growth factor:** the **geometric** mean, not the arithmetic mean.

> [!EXAMPLE] Example 2: Average growth over three years
> Revenue: 100, 150, 120, 172.8 billion VND.
> **Year by year:** up 50%, down 20%, up 44%.
> **Arithmetic mean:** $(50 - 20 + 44)/3 \\approx 24.7\\%$.
> **Geometric mean:** $\\sqrt[3]{172.8/100} - 1 = 1.2 - 1 = 20\\%$.
> **Check:** 100 rising by 20% three times: 120, 144, 172.8. It matches.
> **The arithmetic mean of 24.7%** would give 193.9, higher than reality.

> [!TIP] Vietnam in focus: quarterly GDP growth
> In 2025 GDP grew by 7.05% in quarter I, 8.16% in quarter II, 8.25% in quarter III, 8.46% in quarter IV and 8.02% for the whole year. These figures compare with the **same period of the previous year**, so seasonal effects are removed.
> The arithmetic mean of the four quarters is 7.98%, not exactly the 8.02% for the year, because the quarters differ in size. If you want the annual figure, use the published one; do not average the quarters yourself.
> Source: [National Statistics Office, 2025 report (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

## 4. The trap of spurious regression

Two series that both rise over time almost always have a high correlation, even when unrelated. The number of bubble tea shops and the number of e-wallet users both rise, and a regression gives a very beautiful $R^2$. This is called **spurious regression**.

Three steps to avoid it:

1. Plot the data over time before running anything.
2. Use **changes** instead of the original values.
3. Check Durbin-Watson. A high $R^2$ together with a very low $d$ is a warning sign.

For topics with long time data, software such as EViews has stationarity tests and specialised models. This is a direction for further self-study for groups that want to try something new.

> [!WARNING] Common exam mistakes
> **Adding up a point-in-time series.** Inventory, balances and staff numbers cannot be added up.
> **Confusing VIF with Durbin-Watson.** VIF is for multicollinearity, Durbin-Watson for autocorrelation.
> **Concluding that coefficients are biased under heteroskedasticity.** The coefficients are not biased; the standard errors are wrong.

## End-of-chapter self-check

The number of staff is 40 on 01/7, 46 on 01/8, 44 on 01/9 and 50 on 01/10. What is the average number of staff in quarter III?

*Answer: (20 + 46 + 44 + 25)/3 = 45 people.*

---

### Open resources for further reading
- [LibreTexts Statistics](https://stats.libretexts.org/), the part on multiple regression and residual diagnostics.
- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), the chapter on regression.`,at="Independent variables are strongly correlated with each other, so the model can hardly separate the effect of each one.",st="VIF = 1 / (1 − R²j). Below 5 is usually acceptable; some texts use a threshold of 2 or 10.",ot="What does a funnel-shaped residual plot signal?",it="The standard errors, so t and Sig. cannot be trusted. The estimated coefficients are still unbiased.",rt="How does a flow series differ from a point-in-time series?",ht="What is the average level of a point-in-time series with equal intervals?",lt="Take half the first value and half the last value, add the values in between and divide by n − 1.",ct="Tests VIF, Durbin-Watson, heteroskedasticity and time series.",dt="First-order autocorrelation",ut="Severe Multicollinearity",pt="What does the value `Durbin-Watson = 1.98` in the Model Summary table show?",mt="The dependent variable explains 19.8% of the variance",ft="The model has serious positive autocorrelation",gt="The model does not violate the assumption of no first-order autocorrelation (well within 1.5–2.5)",yt="Heteroskedasticity",bt="Multicollinearity",wt="Residuals that widen like a funnel show that the error variance is not constant (Heteroskedasticity).",vt="Inventory at the end of the month measures a state at one moment. The other three measure results over a period of time.",kt="(50 + 120 + 140 + 40) / 3 = 350 / 3 ≈ 116.7. The arithmetic mean of the four numbers, 110, is not correct for a point-in-time series.",xt="Go back to theory, keep one variable or merge the two into a common index, and run again",At="A significant F with no significant individual variable, together with a high VIF, is a sign of multicollinearity. The overlap of information must be reduced.",Tt="Choose what to report, build a compact table, write the equation and interpret it correctly.",qt=`> Question for this lesson: **readers look at only one table in your whole report. What must that table contain?**

After this lesson you can present regression results in a table and an equation so that others can understand and check them *(CLO2, CLO4)*.

## 1. Four pieces of information you cannot leave out

Readers need to know: **how large the effect is** (B), **how certain it is** (SE or confidence interval, p), **how it compares with other variables** (β), and **how good the model is** ($R^2$, F, sample size).

Pasting an SPSS screenshot into a report has three drawbacks: extra columns, hard to read, impossible to edit. Build the table again yourself.

> [!EXAMPLE] Example 1: From SPSS to a compact table
> A sample of 220 people, with repurchase intention as the dependent variable. The figures are illustrative data.
> **Table 1.** *Regression results for repurchase intention*

| Variable | B | SE | β | t | p | VIF |
| :--- | ---: | ---: | ---: | ---: | ---: | ---: |
| Constant | 1.12 | 0.31 | | 3.61 | < 0.001 | |
| Trust | 0.41 | 0.06 | 0.38 | 6.83 | < 0.001 | 1.42 |
| Product description | 0.25 | 0.07 | 0.21 | 3.57 | < 0.001 | 1.36 |
| Time pressure | −0.19 | 0.05 | −0.20 | −3.80 | < 0.001 | 1.18 |
| Social influence | 0.05 | 0.06 | 0.05 | 0.83 | 0.407 | 1.29 |

*Note.* N = 220; R² = 0.46; adjusted R² = 0.45; F(4, 215) = 45.8; p < 0.001.

**Why is this a good table?** Variables have plain names instead of "NT_TB". The number of decimals is consistent. The non-significant variable **is still kept**. The note is enough for a check, for example $0.41/0.06 \\approx 6.83$.

## 2. Two forms of the equation

**Unstandardised**, used for forecasting and interpretation in real units:

$$\\widehat{YD} = 1.12 + 0.41\\,NT + 0.25\\,MT - 0.19\\,AL + 0.05\\,XH$$

**Standardised**, used to compare the strength of effects, with no constant:

$$\\widehat{YD} = 0.38\\,NT + 0.21\\,MT - 0.20\\,AL + 0.05\\,XH$$

Here YD is repurchase intention, NT trust, MT product description, AL time pressure and XH social influence.

Many guides put only the significant variables into the equation. If you drop a variable from the model, you must **run it again**, because the remaining coefficients will change. Deleting a term on paper while keeping the other coefficients as they are is inaccurate.

> [!EXAMPLE] Example 2: Forecasting and interpreting
> **A customer has** trust 4, description 3, pressure 2, social influence 3.
> **Forecast intention:** $1.12 + 1.64 + 0.75 - 0.38 + 0.15 = 3.28$ on a 5-point scale.
> **A good interpretation:** "When trust rises by 1 point on the 5-point scale and other factors stay the same, repurchase intention is 0.41 points higher on average."
> **Wrong interpretation 1:** "When trust rises by 1%, intention rises by 0.41%." The unit is points, not percent.
> **Wrong interpretation 2:** "Trust makes up 38% of repurchase intention." β is not a share.

## 3. Coefficient plot

For a presentation, a dot plot with confidence intervals is easier to understand than a table. Each variable is a dot and the horizontal bar is its 95% confidence interval. If a bar **crosses the zero line**, the effect is not yet statistically significant. Viewers see at once which variables are strong and which remain unclear.

## 4. Presenting the results of assumption checks

One sentence is enough if nothing is violated: "The VIFs of the variables range from 1.18 to 1.42; the residual plot shows no funnel or curve." If something is violated, state how you treated it and how the results changed.

## Check yourself before the next lesson

From Table 1, which variable has the second strongest effect? Why not use column B to answer?

*Answer: product description, |β| is 0.21, slightly higher than time pressure at 0.20. Column B depends on the unit and spread of each variable.*`,St="Compare with hypotheses and earlier studies, explain unexpected results and make well-founded proposals.",Ct="Which columns does a regression table need?",$t="B, SE, β, t, p (usually with VIF) and a note with N, R², adjusted R² and F.",Et="When comparing the strength of effects between variables with different units, by absolute value.",It="What does it mean when the 95% confidence interval of a coefficient contains 0?",Wt="The coefficient is not statistically significant at the 5% level.",jt="What are the four steps of a discussion paragraph?",zt="For honesty, to avoid distorting shared knowledge, and because they often suggest new research questions.",Rt="Coefficient B and its standard error",Pt="The name of the person who entered the data",Lt="The table needs enough information for readers to understand the size of effects, their certainty and the quality of the model. The person who entered the data does not belong in it.",Ot="B is the change in the variable's own units when other factors are held constant. The share of variation explained is R².",Ft="The 95% confidence intervals of three coefficients are: X1 from 0.10 to 0.42; X2 from −0.05 to 0.31; X3 from −0.38 to −0.12. Which coefficients are statistically significant at the 5% level?",Mt="The intervals of X1 and X3 do not contain 0. The interval of X2 contains 0, so the evidence is not enough. X3 is significant although it is negative.",Dt="Results show that delivery speed has a strong effect on satisfaction; price is not in the model. Which proposal is best founded?",Nt="Raise the quality of every aspect of the service",Vt="Shorten packing time and announce the delivery slot in advance",Ht="Present only the most beautiful model",Bt="Present the model based on the original hypotheses and state clearly the other models tried",Xt="An unexpected result is a good source of ideas if it is explained by a new hypothesis that can be tested.",_t='Use "et al." from the FIRST citation: (Hair et al., 2019) or Hair et al. (2019).',Qt="Where do the title and lines of a standard APA 7 Table go?",Gt="About how long is an Abstract and what does it contain?",Yt="150–250 words in 1 condensed paragraph: Background, Objective, Method/Sample size, Key results and Main implications.",Ut='What is the "1–1 match" principle between the text and the Reference List?',Kt="Tests report structure, APA 7 citations, tables and integrity.",Zt="Which part of the report should be written last?",Jt="Results",en="The abstract must state the results and implications, so it can be written accurately only when the other parts are finished.",tn='Which part does the sentence "Trust has a positive relationship with repurchase intention (β = 0.38; p < 0.001)" belong to?',nn="Limitations",an="Service quality is positively related to loyalty in the survey sample",sn="A cross-sectional survey shows an association; it is not enough to confirm causation or to generalise to all customers.",on="An AI tool suggests an article that suits the essay very well. The authors are real, but the article cannot be found on the journal's website. The group should:",rn="Change the journal name to another journal in the same field",hn='Cite it and write "according to AI"',ln="Cite it because the authors are real people",cn="Submit a link to an Essay Report in standard IMRaD & APA 7 form with an SPSS/Excel appendix (marked with the essay rubric of syllabus 077317).",dn="Sound structure (Balanced chapters following IMRaD)",un="Component content (Complete Proposal, Data, Cronbach’s Alpha, EFA, Regression)",pn="Practical implications follow the order of the β* effects, and the limitations of the study are stated clearly.",mn="Which approach does a research process that goes from Existing theory → Hypothesis → Data collection → Testing belong to?",fn="Deductive research starts from general theory and tests it with empirical data.",gn="Snowball sampling",yn="Stratified sampling divides the population by an important characteristic and then selects at random in every stratum.",bn="Ordinal",wn="Nominal",vn="Ratio",kn="For a scale to be reliable in the Cronbach’s Alpha test, what are the two basic conditions?",xn="Alpha < 0.50 and KMO > 0.90",An="Common standard: overall Cronbach’s Alpha ≥ 0.70 (exploratory ≥ 0.60) and corrected item-total correlation ≥ 0.30.",Tn="KMO = 0.75, Sig. = 0.000, but TVE = 38%",qn="In multiple linear regression, which measure is used to check for Multicollinearity?",Sn="The model is not statistically significant because Sig. = 0",Cn="Leave out the Sig. (p-value) column to save space",$n="A standard APA 7 table has its number and title above, uses only clean horizontal lines and has clear notes below.",En="Which behaviour complies with the ethics of scientific research (CLO5)?",In="Changing survey scores to raise Cronbach’s Alpha above 0.8",Wn="Keeping respondents' identities confidential, reporting honestly even rejected hypotheses and citing all sources in full",jn="Research ethics requires protecting participants' confidentiality, absolute honesty about data/results and respect for copyright and citation.",zn="Neither variable is significant",Rn='Add the words "in Vietnam" at the end',Pn='Change it to "The customer is king"',Ln="Duplicate the 30 best responses",On="Drop both factors",Fn="Leave it as it is and move straight on to regression",Mn={"7nc2xjxpim":"15-week roadmap (200 hours), the open Bhattacherjee textbook, the APA 7 standard and the 30–20–50 assessment policy.","1tsk9bmtje0":"Week 1 • 20 hours • CLO1, CLO3, CLO6","44sg7gb86u":"Week 2 • 20 hours • CLO1, CLO3, CLO4, CLO5","1wcarxkeyv0":"Week 3 • 20 hours • CLO1–CLO6 • Group presentation (20%)",w1z4hppmf6:e,"28uwinmbs2r":"Weeks 5 and 11 • 30 hours • CLO1–CLO6","1p3r7hj50q":"Weeks 6 and 12 • 25 hours • CLO1–CLO6","37ir49hqj0":"Week 7 • 10 hours • CLO1–CLO6","63acnm3gpz":"Weeks 8 and 13 • 20 hours • CLO1–CLO6","1sxupsci665":"Weeks 9, 14 and 15 • 25 hours • CLO1–CLO6 • Essay (50%)",t0k9n79jbc:t,u4ltzinf0i:n,kmefdxiqz2:a,"2ehu0mrhlv8":`> This course follows a single project: you ask a question about business, then find the answer yourself with data.

## 1. Overview of Business Research Methods (077317)

- **Size:** 4 credits, 200 hours: 45 hours of theory, 30 hours of practice and 125 hours of self-study.
- **Main textbooks in the syllabus:** Bougie and Sekaran (2020); Cronk (2019) on SPSS; Dinh Phi Ho and Vo Thi Lan (2018); Tran Tien Khai (2014).
- **Open materials:** [Social Science Research by Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), [APA Style](https://apastyle.apa.org/).

## 2. Roadmap

| Week | Content | Project work |
| :--- | :--- | :--- |
| 1–3 | Chapters 1 to 3 | Choose a problem, write the proposal, present |
| 4–5 | Chapters 4 and 5 | Design the questionnaire, learn to process data |
| 6–8 | Chapters 6 to 8 | Learn regression and how to present results |
| 9 | Chapter 9 | Outline of the report |
| 10–13 | Practice | Real survey, run SPSS, discuss |
| 14–15 | Completion | Submit the essay, present |

## 3. How to study each chapter

1. Read the short lectures and do the *Check yourself* part before looking at the answer.
2. Go through the flashcards to remember terms and test thresholds.
3. Take the timed quiz. Wrong answers are saved in the *Mistake Notebook*.
4. Apply it at once to your group's project.

> [!NOTE] Assessment policy & Certificate
> **Weights in the syllabus:** assignments **30%**, presentation **20%**, final essay **50%**.
> **On the LMS:** quizzes are for review. Complete at least 80% of the materials and score at least 4.0/10 to receive the certificate.`,"2d6tlgy8l63":"An international-standard open university textbook from the University of South Florida (USA), free to download as a PDF and to compare chapter by chapter with this course.","14oynmfrg5e":"The textbook [Social Science Research: Principles, Methods, and Practices](https://digitalcommons.usf.edu/oa_textbooks/3/) by Prof. Anol Bhattacherjee (CC-BY 3.0) fully covers research philosophy, research design, sampling, measurement, surveys, quantitative/qualitative data analysis and research ethics.","25lvnq03861":"The official site of the American Psychological Association (APA), with guidance on in-text citations, reference lists and tables.","1iddd6u5m4d":"Consult [APA Style 7th Edition](https://apastyle.apa.org/) directly and use the free reference manager [Zotero](https://www.zotero.org/) to avoid citation errors and control plagiarism in your research essay.","288wkvu6cu6":"Tell deduction from induction, and qualitative from quantitative and mixed research, in order to choose an approach.","1vrvo9hntp":`> Question for this lesson: **a director says "I know what customers like, I have been in this business for 20 years". Why is research still needed?**

After this lesson you can distinguish research approaches and choose the one that fits your question *(CLO1, CLO6)*.

## 1. What makes a study scientific?

Experience is very valuable, but it has three weaknesses: it comes only from what one person has met, it easily remembers what suits us, and others cannot check it. Scientific research tries to overcome this with four principles:

- **Systematic:** it follows a clearly described process.
- **Evidence-based:** it uses observable data.
- **Repeatable:** others can follow it and check.
- **Falsifiable:** we say in advance what would show that we are wrong.

The fourth principle is the most important. "Good service pleases customers in a way that cannot be measured" is not a scientific statement, because no data can refute it.

## 2. Deduction and induction

| | Deduction | Induction |
| :--- | :--- | :--- |
| Starts from | Theory | Observation |
| Path | Hypotheses, data, testing | Data, patterns, theory |
| Typical question | "Does X affect Y?" | "What is going on here?" |
| Usually goes with | Quantitative | Qualitative |

In practice, researchers move back and forth between the two directions. You interview to get ideas and then survey to check them.

> [!EXAMPLE] Example 1: One question, two paths
> **Topic:** why do students abandon online shopping carts?
> **Deductive path:** perceived risk theory says that buyers hesitate when they see risk. Hypothesis: the higher the perceived risk, the lower the intention to complete the order. Survey 250 people to test it.
> **Inductive path:** sit next to 12 students while they shop and note what they say and do. You discover that many use the cart to **compare prices** and never meant to buy.
> **What is interesting:** the inductive path shows that an "abandoned cart" is not necessarily a problem. The deductive path measures which factor is stronger.
> **Combining them:** use the qualitative finding to add the variable "price comparison habit" to the model.

## 3. Research paradigms

A **research paradigm** is the researcher's belief about reality and about how we can know it.

- **Positivism:** reality is objective and measurable. Prefers figures.
- **Interpretivism:** meaning is created by people in context. Prefers interviews and observation.
- **Pragmatism:** choose the method that best answers the question. Suits mixed research.

No paradigm is "more right". What to avoid is inconsistency, for example interviewing 8 people and then concluding in percentages.

## 4. Qualitative, quantitative, mixed

**Qualitative** research answers "why, how" with words and images from a small, purposefully chosen sample. **Quantitative** research answers "how much, how strongly" with numbers from a large sample. **Mixed** research combines both in a clear design.

Three corresponding processes in business topics:

1. **Building theory:** observe, interview, code, propose a model.
2. **Testing theory:** model, hypotheses, survey, analysis.
3. **Mixed:** interview to adjust the model and scales, then survey.

> [!EXAMPLE] Example 2: Choosing an approach for three questions
> **"How do older market traders experience the move to selling online?"** Suits qualitative research, because we need to understand the experience.
> **"Delivery fee and delivery time: which affects purchase intention more strongly?"** Suits quantitative research.
> **"Which factors make small traders reluctant to go digital, and how much does each weigh?"** Suits mixed research, because it needs both exploration and measurement.
> **A sign of the wrong choice:** you like running SPSS, so you try to turn the first question into a survey.

Back to the director with 20 years of experience: that experience is a wonderful **source of hypotheses**. Research helps us know which hypotheses still hold for today's customers.

## Check yourself before the next lesson

Your group reads technology acceptance theory, sets three hypotheses and then surveys 300 people. Is this deduction or induction?

*Answer: deduction, because it goes from theory to data.*`,lpk9xi6btb:s,"27nvlya2t83":`> Question for this lesson: **is "E-commerce in Vietnam" a research topic?**

After this lesson you can narrow a broad area down to a feasible research question *(CLO1, CLO6)*.

## 1. Area, problem, question

- **Area:** the field of interest, for example e-commerce.
- **Problem:** what is not right or not yet known in that area.
- **Research question:** a specific question that data can answer.

"E-commerce in Vietnam" is only an area. There are two sources for going further:

**From practice:** the gap between the desired and the current state, customer complaints, unusual figures.

**From theory:** earlier results that contradict each other, new contexts nobody has examined, mechanisms not yet explained. This is a **research gap**.

> [!EXAMPLE] Example 1: Narrowing down in four steps
> **Step 1, area:** livestream selling.
> **Step 2, what is not right:** many viewers, but a high return rate.
> **Step 3, rough question:** why do people return goods bought through livestreams?
> **Step 4, research question:** "How do time pressure and the level of product description in livestreams affect post-purchase regret among students in Ho Chi Minh City?"
> **Check:** it has clear variables (time pressure, description, regret), a population and a scope, and it can be measured.

## 2. A gap is not "nobody at my university has done this"

Changing the place without a reason contributes very little. Say **why** the new context may give a different result. For example, cash on delivery lowers the buyer's risk, so the effect of trust may be weaker than in countries where people prepay by card.

Four types of gap that students can use easily:

| Type | Sign |
| :--- | :--- |
| Contradiction | Paper A finds an effect, paper B does not |
| Context | New conditions may change the result |
| Mechanism | We know X affects Y but not through what |
| Method | Earlier work asked only about intention, not behaviour |

## 3. Evaluating with FINER

**Feasible, interesting, novel, ethical, relevant.** For students, the **feasible** criterion should be considered first: can you reach enough respondents within two weeks? Are data available? Does the group have the analysis skills?

> [!EXAMPLE] Example 2: Scoring three topics
> **A, the impact of artificial intelligence on world economic growth:** important but far beyond your resources. Feasible 1/5.
> **B, students' satisfaction with the university canteen:** very feasible, but done many times and contributes little. Novel 1/5.
> **C, why students sign up for free trials of paid apps and forget to cancel, and whether expiry reminders reduce this:** feasible 4, novel 4, relevant 5.
> **Choice:** C.
> **B can be rescued:** change it to "Does showing the calorie content change what students choose?". It goes from measuring general satisfaction to a question with a mechanism.

## 4. Where does creativity in research come from?

The syllabus asks you to train your ability to discover new factors. Three habits help: note down what surprises you every day, read the "limitations and future research" part of papers, and borrow concepts from other fields. The concept of "loss aversion" from psychology changed the whole field of marketing.

## Check yourself before the next lesson

Why is "Why do young people like shopping online?" not yet a good research question?

*Answer: it names no variables, "young people" has no scope, and the question already assumes that they like it.*`,"70al9rddru":"Master population, sample, observation, characteristic, measurement scale and variable coding.",dp0l4aircf:o,"8l1729cdte":"Fix in memory Deduction vs Induction, Positivism vs Interpretivism, Qualitative/Quantitative and the FINER criteria.",opxyqjt7su:i,d9jelvhg6z:r,"2cnva4v67cj":"What sequence does Inductive research follow?",efuphtoeny:h,"1paq1xodcoa":"What is the core difference between Positivism and Interpretivism?","6hhtg97zbm":"Positivism sees reality as objective and measures it with numbers (quantitative); Interpretivism sees reality as subjective and seeks deep meaning (qualitative).","8jlifueb0q":"When should Mixed Methods research be used?",fws15ljzhq:l,"2djduxdznk3":"What is a Research Gap?","7377omac40":"A part of knowledge that has not been resolved, on which earlier studies contradict each other, or which has not been tested in a new context/population.","13f0m8px30z":"What are the 5 FINER criteria for a good research problem?","1e6mqsxdh3z":"Feasible, Interesting, Novel, Ethical, Relevant.","27d0cemi7os":"Tests recognition and application of deduction/induction, qualitative/quantitative research and identifying research problems.",ruz5k5hedl:c,z0gy2rajgm:d,"27bt2qk3zod":"Historical analysis","2cj0l501q6b":"Ethnography","123yed1t6gy":"Inductive","1ycfnbv6tm1":"Going from an existing theory (TAM) → hypotheses → testing with quantitative data is Deductive thinking.","2404h9e28nz":"Which paradigm emphasises objectivity, separates the researcher from the subject and prefers testing with statistics?","1zqutnz3ukg":"Phenomenology","27tfei0hgwe":"Social constructivism (Constructivism)",g7llw47fbm:u,"70xisildw7":"Positivism","1tyswiwnqe":"Positivism holds that scientific knowledge must be objective, measurable and tested with empirical data.","945dqeixz7":"Which of the following is NOT a feature of Qualitative Research?",yoctdmicwg:p,"28tvl7o3ngt":"Testing hypotheses with a multiple regression model on a large sample","17iw6z7mj7o":"Data in the form of words, texts and observation notes","4flha72j4z":"A small, purposefully chosen sample","1fbcxxpi7qd":"Testing hypotheses with multiple regression on a large sample is typical of quantitative research.","2b6ifthpjs7":"A group of students interviews 10 online shop owners in depth to adjust the wording of the questionnaire, then surveys 250 customers to run SPSS. Which process is the group using?","10sxp1uozjf":"Purely qualitative","10eytkzdobi":"Randomised controlled trial (RCT)",wobl5xixfz:m,"17zoebqalcg":"Purely quantitative","1e6nh3ue6u4":"Combining qualitative research (adjusting scales) followed by quantitative research (testing the model) is an exploratory sequential mixed design.","1fvy3awhpt4":"Which is the best statement of a Research Problem?",cf8ohe35pm:f,"12lyz66a0s9":"Which factors affect the intention of students in Ho Chi Minh City to continue using food delivery apps?",d5rk1fmvf0:g,utsoxdj424:y,v4d7pqzawq:b,"1yxrfcymo8h":'In the FINER criteria for evaluating a research topic, which factor does the letter "F" (Feasible) refer to?',"2carnfi07rd":"Whether time, budget, access to data and skills make it feasible","1iyk5mqh1xs":"Compliance with the APA citation standard","2f112b4xuq1":"The novelty of the theoretical model",m2n2gtgpyu:w,"1xqab2a202a":"Feasible assesses whether the researcher has enough resources, time, sample data and techniques to complete the topic.","13vgssw9zmh":"Studies abroad find that trust strongly affects online purchase intention. Which reason turns a repeat study in Vietnam into a valuable gap?","2g89pu1ofp8":"Foreign papers are often hard to read",au7g3wxu4e:v,"15anb4oj8rl":"The group has many friends to send the survey to",fmvk2trxv0:k,pjyxq6do3c:x,"16q8ciia3y8":'A dataset has the variable "branch" coded 1 to 4 and the variable "revenue". Which calculation is meaningful?',tfe0umh2rk:A,t9k9gweixn:T,"27i2admixxc":"The mean revenue of each branch",fktri2rgox:q,utcpg8mycv:S,"1lgtubn07we":"Understand the role of theory, evaluate secondary data and choose how to collect primary data.","1hwwfij1ut8":`> Question for this lesson: **there are free data online, so why do we still have to run surveys?**

After this lesson you can choose a background theory, evaluate how reliable existing data are and choose a way to collect new data *(CLO1, CLO3, CLO5)*.

## 1. What is theory for?

A **theory** is a systematic explanation of **how and why** concepts are related. It helps you choose variables, predict the direction of effects and explain results.

| Theory | Main idea | Often used for |
| :--- | :--- | :--- |
| Planned behaviour (TPB) | Attitude, subjective norms and behavioural control lead to intention | Purchase intention, entrepreneurial intention |
| Technology acceptance (TAM) | Usefulness and ease of use lead to attitude and intention | Apps, e-wallets |
| Service quality (SERVQUAL) | Five components of quality | Banks, hotels |
| Stimulus, organism, response (SOR) | The environment affects emotion and then behaviour | Livestreams, shops |

Choose a theory because it **fits the question**, not because an earlier class used it. One good theory is enough. Joining four theories usually makes a model messy.

## 2. Secondary data

These are data already collected by others: government statistics, financial statements, industry reports, papers. Their advantages are speed, low cost and large scale. Their drawback is that they were not designed for your question.

**Five questions before using them:** who collected them, for what purpose, how, when, and do the definitions of the variables match yours?

> [!EXAMPLE] Example 1: Two figures for "the e-commerce market"
> **Source A:** sales on four large marketplaces, collected with a data-scraping tool.
> **Source B:** online retail revenue including marketplaces, websites and social media, estimated from surveys.
> **If you combine A for 2024 with B for 2025** to calculate the growth rate, the result is completely wrong because the two scopes differ.
> **The right way:** use the same source for every year and state the definition.
> **Sentence for the paper:** "The figures cover only four large marketplaces and exclude sales through websites and social media."

> [!TIP] Vietnam in focus: read the scope of the source carefully
> Metric reported sales of 429.7 trillion VND on the four large marketplaces in 2025. The National Statistics Office reported total retail sales of goods and consumer service revenue of 7,008.9 trillion VND in the same year.
> Dividing the two gives about 6.1%. Treat this only as a rough comparison, because the two sources collect data differently and the second figure also includes services such as food and accommodation.
> Source: [Metric on Brands Vietnam (in Vietnamese)](https://www.brandsvietnam.com/congdong/topic/thi-truong-tmdt-viet-nam-nam-2025-nhung-chuyen-dich-dang-chu); [National Statistics Office, 2025 report (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

## 3. Primary data

You collect these yourself for exactly your question. Four main ways:

- **Survey:** many people, standardised questions.
- **In-depth interviews, focus groups:** few people, deep understanding.
- **Observation:** shows real behaviour instead of what people report.
- **Experiment:** change one factor and compare groups. This is the strongest way to speak about **causation**.

The answer to the opening question: existing data rarely measure exactly your concept, such as "students' level of post-purchase regret". On the other hand, do not survey what an official source has already published.

> [!EXAMPLE] Example 2: Making a table of data needs
> **Topic:** do expiry reminders help students avoid forgetting to cancel paid apps?
> **To know the size of the problem:** secondary data; look for reports on subscription services.
> **To understand why people forget:** interview 8 to 10 students.
> **To know how common it is:** survey 250 students.
> **To know whether reminders work:** a small experiment, one group reminded and one not, divided at random.
> **Benefit of the table:** every piece of data is tied to a question and nothing unnecessary is collected.

## Check yourself before the next lesson

You want to know whether customers really read nutrition labels. Should you ask or observe?

*Answer: observe, because people usually say they read more than they do. You can also ask after observing in order to understand the reasons.*`,"34odfkaigb":"Compare probability and non-probability sampling and draw up a six-step survey plan.","130636g05oy":`> Question for this lesson: **1,500 people answer a survey posted on your personal page. Is such a large sample good?**

After this lesson you can choose a suitable sampling method and write honestly about its limits *(CLO3, CLO4, CLO5)*.

## 1. From population to sample

- **Target population:** who, where, when.
- **Sampling frame:** the list you can reach.
- **Sample:** the people chosen.
- **Respondents:** the people who actually answer.

Each step down can create distortion. The frame misses people, busy people do not answer, and those who answer often differ from those who skip.

## 2. Probability sampling

Each element has a chance of being chosen that is **known and not zero**.

- **Simple random:** drawing lots from a list.
- **Systematic:** calculate the interval $k = N/n$ and start at random.
- **Stratified:** divide into groups by an important characteristic and sample from **every** group.
- **Cluster:** divide into natural groups, choose **some** clusters and survey within them.

> [!EXAMPLE] Example 1: Stratifying a university
> A university has 8,000 students: Economics 3,600, Technology 2,800, Languages 1,600. A sample of 400 is needed.
> **Sampling fraction:** $400/8\\,000 = 5\\%$.
> **Economics:** 180. **Technology:** 140. **Languages:** 80. Total 400.
> **If you want to analyse Languages separately:** 80 people may be too few. You take 120 from this faculty, fewer from the others, and then **apply weights** when calculating the overall result.
> **If you sample by cluster:** choose 10 classes at random and survey everyone in them. It is cheaper, but students in the same class are alike, so it is usually less accurate for the same number of people.

## 3. Non-probability sampling

- **Convenience:** ask whoever is easy to meet.
- **Judgement:** choose suitable people on the basis of your knowledge.
- **Quota:** set targets by group, then find enough people.
- **Snowball:** one person introduces another.

Most student projects use these methods because no list of the population exists. That is acceptable if you **say so clearly** and **do not over-generalise**. Combining with quotas makes the sample less skewed.

The answer to the opening question: the 1,500 people are mostly your friends and people like you. A large sample reduces **random error** but cannot fix **systematic bias**. The result is only a more precise version of a wrong answer.

> [!EXAMPLE] Example 2: Bias from people who do not respond
> You send a satisfaction survey to 1,000 customers; 200 respond and 60% say they are satisfied.
> **Suppose** that of the 800 silent people only 35% are satisfied: 280 people.
> **The true rate:** $(120 + 280)/1\\,000 = 40\\%$, not 60%.
> **How to reduce it:** two polite reminders, a shorter questionnaire, comparing the respondents' characteristics with the customer list.
> **How to write it:** "The response rate was 20%. The result may be higher than reality if dissatisfied customers responded less."

## 4. A six-step survey plan

1. Define the population.
2. Find a sampling frame.
3. Choose a sampling method.
4. Calculate the sample size; see Chapter 4.
5. Collect data and monitor the response rate by group.
6. Check for errors and clean the data.

**Sampling error** comes from surveying only a part. **Non-sampling error** comes from poor questions, dishonest answers and data entry mistakes. The second type is usually larger, and a bigger sample does not cure it.

> [!WARNING] Common exam mistakes
> **Confusing stratified with cluster sampling.** Stratified sampling takes people from every group. Cluster sampling takes only some groups.
> **Placing quota sampling among probability methods.** Quota is non-probability because the interviewer chooses the people.
> **Writing "the sample represents Vietnamese people"** for an online convenience survey.

## End-of-chapter self-check

A list has 1,200 customers and you need 80 people by systematic sampling. What is the interval? If you start from number 6, which number is next?

*Answer: the interval is 15; the next person is number 21.*

---

### Open resources for further reading
- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), the chapters on theory and sampling.`,"1muo8qm40uj":"Distinguish primary/secondary data, the sampling frame and probability/non-probability sampling techniques.",h7d7v0pfgv:C,"27og96aw5sx":"The actual list of elements in the target population from which the researcher draws the survey sample (e.g. a company's list of employees).",zfgrgt94sm:$,"25xb1cos57l":"Every element in the population has a chance (probability) of being chosen that is known and greater than 0.","26tannl5kwq":"How do Stratified and Cluster sampling differ?","2ejai75qipn":"Stratified sampling draws from ALL strata; Cluster sampling chooses SOME natural clusters at random and then surveys within the chosen clusters.","12gd5qvbam2":"When is Snowball Sampling used?","21xthbxy9gq":"When the research subjects are hard to reach or no list exists (e.g. angel investors, founders of start-ups in niche fields) — earlier respondents introduce later ones.","27l6w6sy4q3":"How is Systematic Sampling carried out?","4zch3hxby7":"Calculate the interval k = N/n, choose a random starting point from 1 to k, then take one element every k elements.","12stleoen4f":"What is Sampling Bias?","1szbaab2nbt":"A systematic distortion that makes the sample unrepresentative of the target population (e.g. surveying only first-year students to draw conclusions about all Vietnamese consumers).",y969e7wgm0:E,"1tj2jx870jr":"What type of data are the audited financial statements of 50 listed companies downloaded from the Stock Exchange?","1cs0zqk2n20":"Questionnaire survey data","18948mhv3wh":"Experimental data","2d319t4mhf2":"Qualitative primary data","46qj88eaiu":"Secondary Data","1ur3uyzzeam":"Data already collected and published for another purpose before the researcher uses them are secondary data.",dvxeg46c41:I,"27wbwiwfj4r":"Quota sampling","21tx5cfbu3e":"Convenience sampling","2d68hp90fwo":"Stratified sampling",vjs5ert7v:W,"19ak3fhnx7e":"Stratified sampling is a probability sampling technique; the other 3 options are all non-probability.",qyoototrag:j,"1r22ph37qpt":"Systematic Sampling","29fjuzrda8m":"Simple random","1808ilrbeyf":"Judgement sampling","1n0bhlfzc7p":"Cluster sampling","25gwb80ljz8":"The interval is $k = 2000/200 = 10$; choosing a random starting point and then taking people regularly at interval $k$ is Systematic sampling.","2aij1zb0u3q":"A company has 60% of its customers in Ho Chi Minh City and 40% in Hanoi. In a proportionate stratified sample with $n = 250$, how many customers should be chosen in Hanoi?",rcxkv1zwsd:z,wwqnz7j3wm:R,"15b7n1it1g0":"Snowball Sampling","1shthsjvnr7":"Simple random sampling",dw232l1q26:P,"1qdjnl91npr":"Systematic sampling","1zhf1gu641g":"Snowball Sampling is especially effective for specialised groups that are hard to reach and are connected with one another.","2a52p9huro8":"What is the greatest limitation of Convenience Sampling?",b4ykjgy6qq:L,"1f71n4qg2gq":"It cannot be used for online surveys",gfvoa575uy:O,"2dxgbkko4vl":"The cost is too high","1i4pxcczrrn":"Convenience sampling is fast and cheap but easily biased (it reflects only people who are easy to reach), which limits generalisation.","16jwsu32swf":"A group surveys 500 people through Facebook shopping groups. Which sentence is properly worded for the report?","1v3duuaar5j":"The results represent Vietnamese consumers because the sample exceeds 385","25jqzjzlyzj":"The results are 95% accurate",e4e225xsrk:F,"16j75zk6mqc":"The results reflect the group of respondents, mainly people already used to shopping online",h9c3gnwxbb:M,c1j7f5caq5:D,"1oilx2unvxc":`> Question for this lesson: **you have summarised 15 papers carefully, so why does the lecturer still write "not yet a literature review"?**

After this lesson you can build the framework of a proposal and write a review paragraph that synthesises *(CLO1, CLO3, CLO4)*.

## 1. A proposal is a contract

A **proposal** answers: what to study, why it is worth doing, how to do it and whether it can be done. Writing it carefully saves a great deal of time later, because fixing a model on paper is cheaper than fixing it after the survey.

| Part | Question it must answer |
| :--- | :--- |
| Title | Which variables, which population, where? |
| Rationale | Why does it matter? |
| Objectives, questions | What exactly do we want to know? |
| Literature review | What is known, what is missing? |
| Model, hypotheses | What do we predict, and why? |
| Methods | How will data be collected and analysed? |
| Schedule | When will each task be finished? |
| References | Which sources is it based on? |

**Consistency check:** every question must have a matching objective, hypothesis, questionnaire item and analysis. This is what graders examine most closely.

> [!EXAMPLE] Example 1: A consistency table
> **Question 1:** does product description reduce regret? **Hypothesis:** negative effect. **Scales:** MT1 to MT4, HT1 to HT3. **Analysis:** regression. Complete.
> **Question 2:** do men and women differ? **Hypothesis:** missing. **Analysis:** missing.
> **Hypothesis 3:** income affects regret. **Questionnaire:** no question about income.
> **Fix:** add a test of differences for question 2; add an income question or drop hypothesis 3.

## 2. Finding literature

Use Google Scholar and your university's digital library. Search tips:

- Put phrases in quotation marks: \`"purchase regret"\`.
- Combine keywords: \`"livestream" "impulse buying" Vietnam\`.
- Open the best paper, look at its reference list (going backwards) and at "Cited by" (going forwards).

Evaluate the source: is it peer-reviewed, is the method clear, has it been retracted? Be careful with journals that publish anything for a fee.

## 3. The synthesis matrix

Summarising papers one after another is not yet a review. A review **organises knowledge by theme** to show what is alike, what differs and what is missing.

> [!EXAMPLE] Example 2: From list to synthesis
> **Matrix (hypothetical):** Paper A, sample of working people, time pressure increases regret. Paper B, students, weak effect. Paper C, students, strong effect when returns are not allowed.
> **Listing style:** "A studied... B studied... C studied..."
> **Synthesis style:** "The studies agree that time pressure is related to regret (A, B, C) but differ on its strength. The difference may come from the return policy, a factor that A and B did not consider."
> **The gap appears naturally:** the role of the return policy.

If you use AI to find or summarise papers, open every original. AI can create papers that do not exist, and one fake source is enough to ruin the credibility of the whole proposal.

## Check yourself before the next lesson

A review paragraph has six sentences, and every sentence begins with an author's name. What is this a sign of? How do you fix it?

*Answer: it is a list. Begin sentences with the main idea or the point of agreement and put the authors' names in parentheses.*`,"1959mew3ywg":"Distinguish types of variables, argue for each hypothesis and draw a compact model.","1vyy66rglvw":`> Question for this lesson: **a model with 12 arrows looks beautiful. Why is it usually a bad sign?**

After this lesson you can build a model with variables in the right roles and write hypotheses with reasons *(CLO1, CLO3, CLO6)*.

## 1. Four roles of variables

- **Independent variable:** the factor that acts.
- **Dependent variable:** the outcome to be explained.
- **Mediating variable:** lies in between and explains **why** X leads to Y.
- **Moderating variable:** changes the **strength or direction** of a relationship; it answers "when, for whom".

There are also **control variables** such as age and income, included to remove confounding influences.

> [!EXAMPLE] Example 1: Mediator or moderator?
> **Basic relationship:** high star ratings increase purchase intention.
> **Mediator:** high ratings make customers **trust** more, and with more trust they want to buy. Trust is the mediator.
> **Moderator:** the effect of ratings is stronger for **first-time buyers** and weaker for regular customers. Buying experience is the moderator.
> **Test:** does X change this variable? If yes, think of a mediator. If not, but this variable makes the relationship stronger or weaker, think of a moderator.
> **Star ratings do not turn you into a regular customer**, so experience cannot be a mediator here.

## 2. Writing hypotheses

A good hypothesis states the variables, the direction of the effect and the population, and can be refuted. Before each hypothesis there must be a paragraph of argument with three ideas: **what theory says**, **what earlier studies found**, **why it still holds or differs in this context**.

> [!EXAMPLE] Example 2: A sample argument paragraph
> **Theory:** when product information is clear, buyers' expectations are closer to reality.
> **Earlier studies:** papers on online shopping show that detailed descriptions go together with less disappointment (cite real sources here).
> **Context:** in a livestream, viewers decide within minutes and rarely reread the description, so what the seller says matters even more.
> **Hypothesis H1:** "The completeness of product description in livestreams has a negative effect on students' post-purchase regret."
> **What would refute H1?** A coefficient that is not statistically significant or has a positive sign.

## 3. A compact model is a good model

Every arrow is a promise: it needs an argument, a scale and a large enough sample. Twelve arrows with 200 responses usually lead to sketchy arguments and a long questionnaire that makes respondents tick at random. For a group essay, **three to five hypotheses**, well argued, are reasonable.

**How do you add a new factor properly?** The syllabus encourages creativity, but creativity is not adding random variables. Start from interviews or from what earlier papers could not explain, and then show that the factor differs from existing variables.

## 4. Adopting existing scales

Find a tested scale, cite its source, translate it into Vietnamese and ask someone else to translate it back to check the meaning. Then interview a few people to see whether they understand it correctly. Record every change.

## Check yourself before the next lesson

"Advertising increases brand awareness, and awareness increases purchase intention." What type of variable is awareness?

*Answer: a mediating variable, because it receives the effect of advertising and passes it on to purchase intention.*`,"1i6eerl6609":"Build frequency and grouped tables and choose the right chart to show the research problem.","2banxtpgvkw":`> Question for this lesson: **the figures are the same, so why does your chart mislead viewers?**

After this lesson you can present qualitative and quantitative data in honest tables and charts *(CLO2, CLO3, CLO5)*.

## 1. Why is this needed already in the proposal?

The problem statement is more persuasive when figures are presented concisely. Pilot results also need to be summarised before the main survey.

## 2. Qualitative data

Use a table of **frequencies** (counts) and **relative frequencies** (proportions). A bar chart suits comparisons. Use a pie chart only when there are few groups and the parts add up to 100%.

> [!TIP] Vietnam in focus: when should you use a pie chart?
> In 2025 Vietnam's GDP consisted of agriculture, forestry and fisheries 11.64%; industry and construction 37.65%; services 42.75%; product taxes less subsidies 7.96%. The four parts add up to exactly 100%, so a pie chart is suitable.
> In contrast, the shares of people using each social network do not add up to 100%, because one person uses several networks. A bar chart must be used then.
> Source: [National Statistics Office, 2025 report (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

## 3. Quantitative data and grouping

When there are many values, we divide them into classes. The width of equal classes is:

$$h = \\frac{x_{max} - x_{min}}{k}$$

where $k$ is the number of classes, usually from 5 to 10. The classes must **not overlap** and must **leave nothing out**.

> [!EXAMPLE] Example 1: Grouping the coffee spending of 40 students
> The smallest value is 10 and the largest 110 thousand VND a week. Choose 5 classes.
> **Class width:** $h = (110 - 10)/5 = 20$ thousand.
> **From 10 to under 30:** 8 people, 20%.
> **From 30 to under 50:** 14 people, 35%.
> **From 50 to under 70:** 10 people, 25%.
> **From 70 to under 90:** 5 people, 12.5%.
> **From 90 to 110:** 3 people, 7.5%.
> **Reading the result:** 55% spend under 50 thousand. The distribution is skewed to the right, so the median describes the "typical person" better than the mean.
> **Error to avoid:** writing "10–30" and "30–50", because someone who spends exactly 30 belongs to both classes.

## 4. Choosing a chart

| Purpose | Chart |
| :--- | :--- |
| Compare groups | Bar |
| See a distribution | Frequency chart (*histogram*) |
| Over time | Line |
| Relationship between two numerical variables | Scatter |
| Compare the distributions of several groups | Box |

> [!EXAMPLE] Example 2: The cut axis
> The satisfaction scores of two branches are 4.1 and 4.3 on a 5-point scale.
> **Bar chart with an axis starting at 4.0:** the second bar is **three** times as tall as the first, because $0.3/0.1 = 3$.
> **Axis starting at 0:** the two bars are almost equal, which matches a difference of about 5%.
> **Rule:** a **bar** chart must start at 0. A **line** chart need not, but this must be stated clearly.

Every chart needs a title, units, a source and the sample size. Avoid three-dimensional effects because they distort proportions. In the text, do not read out every number again. State **what is most noteworthy**.

> [!WARNING] Common mistakes in proposals
> **A review that lists** authors one by one.
> **Confusing mediators with moderators.** A mediator answers "why", a moderator answers "when".
> **Using a pie chart for a question that allows several answers.**

## End-of-chapter self-check

In a survey of 80 people, 28 choose e-wallets. What is the relative frequency? If each person may choose several payment methods, which chart should be used?

*Answer: 35%; use a bar chart because the proportions add up to more than 100%.*

---

### Open resources for further reading
- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), the chapters on theory and research design.
- [OpenStax Business Statistics 2e](https://openstax.org/details/books/introductory-business-statistics-2e), chapter 2 on presenting data.`,"2cmwel1r91h":"Master the structure of a Proposal, the Synthesis Matrix and the 4 types of variables (Independent, Dependent, Mediating, Moderating).","2dtrfzxbci6":"What is the main purpose of a Literature Review?","1ax55xvy6iu":"To organise existing knowledge, find the Research Gap, adopt reputable scales and provide the basis of argument for the model/hypotheses.","1p2e09ehnmc":"How does a Synthesis Matrix help?","13bz0oc8h7h":"It compares papers systematically by variables, theory, sample and results, and avoids disconnected summaries of each paper.","2g9jns7ggpz":"How do a Mediator and a Moderator differ?","109p113y4fj":"A Mediator explains the transmission mechanism (X → M → Y); a Moderator strengthens, weakens or reverses the relationship between X and Y.","22qt9x5yy1t":"What requirements must a research Hypothesis meet?","1hny45an158":"It states clearly the relationship (positive/negative) between specific variables, has a theoretical basis and can be tested with empirical data.","8td251cjke":"What are the 2 core independent variables of the TAM model (Davis, 1989)?","1zie5vbqrvj":"Perceived Usefulness (PU) and Perceived Ease of Use (PEOU).","14cjvcd9tep":"How do you make sure a research proposal is scientific?","2fcsmq8h6pn":"Question – Objective – Model – Scale – Analysis method must be consistent (alignment), reputable sources must be cited and there must be no plagiarism.","14h6zltwsd2":"Tests the structure of a proposal, recognising independent/dependent/mediating/moderating variables and how to review literature.","1451sbiepfv":'In the model "Website quality → Customer trust → Purchase intention", what role does "Customer trust" play?',"1pfoexi2fai":"Independent variable","11n17p4rgpd":"Mediating variable (Mediator)","1qy4eiznwv3":"Dependent variable",uzkvpqmzkr:N,"2862wpjgwif":"Customer trust receives the effect of Website quality and passes that effect on to Purchase intention → a mediating variable.","1ghn9ab65wg":'If the effect of "Price promotions" on "Impulse buying intention" is stronger among low-income customers than among high-income customers, what type of variable is "Income"?',x3s21fj8p4:V,"1n7fjuqpvfp":"Mediating variable","211chnffpw7":"Unmeasurable confounding variable","2ck5bhedpbk":"A variable that changes the strength (stronger/weaker) of the relationship X → Y is a Moderator.",vbygyw30xg:H,h2m0etjttd:B,ea2fzi114b:X,"90e1b8x6a5":"Synthesising and comparing by theme/variable, pointing out agreements, contradictions and research gaps",k4y0ma4v32:_,dcavn20zka:Q,"17h1chzyhlo":'Which search operator on Google Scholar finds the exact phrase "digital transformation" and also requires the word "SME"?',"1uj1y5pedne":'Quotation marks "..." search for the exact phrase, and the operator AND requires both conditions to appear.',"24dy2pd35wn":"Which component is NOT required in a Research Proposal before the survey is carried out?","1z96b6czwke":"Research questions and objectives",lkk400s1zd:G,"1vbb42hnbxr":"Research model and hypotheses","1w1i343zxll":"Sampling plan and schedule",hfb7is8d7c:Y,"1o2m4o2m098":"Why should you adopt scales published in reputable international journals instead of inventing completely new questions?",d8b3lnmvte:U,s3lpruf32g:K,"173auq29obf":"Because no permission or citation is needed","145qemvt748":"Because they automatically reach Cronbach’s Alpha = 1.0","215un4x3tn7":"Adopting a scale (with citation and suitable adaptation to the context) ensures higher content validity and reliability than creating one from scratch.","197gr9ai42v":"A survey shows that promotions increase purchase intention, but only among people with low brand loyalty. How should the model be drawn?",a0gw7cep33:Z,"23b5fucv9m4":"Promotions are a moderating variable of loyalty","21wzuiwmieo":"Loyalty is a moderating variable of the relationship between promotions and purchase intention","1l2ej4urria":"Purchase intention is an independent variable","6v29b62270":"The effect changes with the level of loyalty, so loyalty is a moderator. Mediation requires promotions to change loyalty first and loyalty then to affect intention.",yqdgry462j:J,"1mrvxur25nn":"A citation error; more references are needed","1i9hbwne8xs":"Not an error; income can be guessed from age",tteqv12qrs:ee,"1opuk6j5vxv":"A lack of consistency; add an income question to the questionnaire or drop this research question","2eqvshxscx":"Every research question must have data that answer it. Check this before the survey, because nothing can be added afterwards.","2a8taq5rszy":"Submit the link to the presentation slides + Research Proposal (Google Slides/Canva/Docs), graded with the presentation rubric of syllabus 077317.","1w4mq4g56hx":`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements for the group presentation (20% of the Final Grade • Contributes to CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)
- **Topic**: Choose 1 empirical research topic in digital business or business management in Vietnam.
- **Required content of the Proposal & Slides**:
  1. Title, Rationale & *Research Gap*.
  2. Objectives, Questions, Population & Scope of the study.
  3. A synthesis matrix of at least **8–10 scientific papers** (with APA 7 citations).
  4. The **proposed research model**, the set of hypotheses ($H_1, H_2, \\dots$) and the planned **Sampling plan**.
- **How to submit**: Paste a public link (*Anyone with link can view*) to Google Slides / Canva / Google Docs.`,e30mnuepq6:te,"26kubekzf1h":"Meets or exceeds the requirements, with no important content missing.","164h4pokc7u":"Scientific content","1equ4fbl8mx":"Accurate; a review with depth, and a tight gap, model and hypotheses.","1r3yv2cjyzt":"Structure of the presentation","1vdrlharj4s":"Logical, coherent structure of talk and slides.",jbpn32i9ap:ne,"1lc211vah7n":"Easy-to-read slides with a clear model diagram.","28qoxbkm244":"Presentation skills",bts72sxpyy:ae,"1bj0nu2br06":"Gestures and interaction","17cll1fbpkr":"Good eye contact and gestures.","27gnhfvclsm":"Time management",upgrog8xum:se,"1m8qnmhu5op":"Answering questions","17bxr3smwbt":"Complete, clear and satisfactory answers.",zz011anz77:oe,"22lz85ow3ek":"Members share the work and support each other when presenting and answering.","1fhe036vydd":"Calculate the sample size in three ways, distinguish qualitative from quantitative fieldwork and choose a form of data collection.",vedliz3smv:ie,"101fe0k06qy":"Write clear questions, order them sensibly, run a pilot, check responses and protect respondents.","1mss1pesyik":`> Question for this lesson: **someone answers all 60 of your questions in 90 seconds. What do you have in your hands?**

After this lesson you can design a questionnaire, check the quality of responses and follow survey ethics *(CLO3, CLO5)*.

## 1. Types of question

- **Closed:** single choice, multiple choice, Likert scale. Easy to analyse.
- **Open:** respondents write their own answer. Rich in information but laborious to process. Have one or two at most.
- **Screening:** removes people outside the population.
- **Attention check:** for example "Please choose level 4 for this item".

The options must be **complete** and must **not overlap**. Add "Other" or "Not applicable" when needed.

## 2. Six errors in writing questions

> [!EXAMPLE] Example 1: Diagnosing and fixing six items
> **"The staff are friendly and delivery is fast":** a double-barreled question. Split it into two.
> **"Do you agree that this wonderful service is worth the money?":** leading. Fix: "The service is worth the money I paid."
> **"Do you buy often?":** vague. Fix: "How many times have you bought in the past 30 days?"
> **"Your hedonic perceived value is high":** jargon. Fix: "Shopping here makes me feel happy."
> **"I do not think that I should not buy again":** double negative. Fix: "I will buy again."
> **"How much did you spend on coffee last year?":** beyond memory. Fix: "How much did you spend last week?"

## 3. Order of the questions

1. Introduction: who is doing it, purpose, time, confidentiality, the right to stop.
2. Screening question.
3. Easy, familiar questions.
4. Main questions, grouped by concept.
5. Sensitive and demographic questions.
6. Thanks and contact details.

A questionnaire should take 5 to 10 minutes. If it is longer, the quality of answers falls noticeably towards the end.

## 4. Choosing a scale

For Likert items, 5 or 7 levels both work, but they must be **uniform** throughout and both ends must be labelled. Each concept should have three or more items, because the reliability of a single item cannot be tested.

## 5. Pilot survey and checking responses

Let 15 to 30 people try the questionnaire and ask how they understand each item. After the main collection, remove responses by **criteria set beforehand**:

- Fails the screening question.
- Fails the attention check.
- Chooses the same level for every item.
- Unusually short time.
- Duplicate.

> [!EXAMPLE] Example 2: Cleaning 260 responses
> **Collected:** 260 responses.
> **Outside the population:** 14. **Failed the attention check:** 17. **Same level throughout:** 9. **Under 90 seconds:** 6 (after removing the groups above).
> **Remaining:** $260 - 14 - 17 - 9 - 6 = 214$ responses, that is 82.3%.
> **In the report:** state the number collected, the number removed for each reason and the number used.
> **Not allowed:** removing responses that "spoil the results" after running the regression.

So what do 60 questions in 90 seconds give you? 1.5 seconds per question is not enough to read it. That is **noise**, and it should be removed under the announced criteria.

## 6. Survey ethics

> [!TIP] Vietnam in focus: a survey is also personal data processing
> The Law on Personal Data Protection No. 91/2025/QH15 has been in force since 01/01/2026. It requires consent that is voluntary and clear in purpose, and silence is not consent.
> The safest way for a student survey is **not to collect** what is not needed: leave out names and phone numbers and turn off automatic email recording. If there is a prize draw, collect contact details on a separate form and delete them after the prizes are given.
> Source: [Thu vien Phap luat, Law 91/2025/QH15 (in Vietnamese)](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx).

Four commitments: voluntary participation, no harm, confidentiality, honesty. Filling in responses yourself to reach the target is **data fabrication**, the most serious offence in research.

> [!WARNING] Common exam mistakes
> **Rounding the sample size down.** 384.16 must become 385.
> **Confusing double-barreled with leading questions.** Double-barreled means two ideas; leading means planting an answer.
> **Asking about income in the very first question.** Respondents easily give up.

## End-of-chapter self-check

"Your age: 18–22, 22–25, over 25." There are two errors. What are they?

*Answer: age 22 belongs to two groups, and there is no group for under 18.*

---

### Open resources for further reading
- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), the chapters on surveys and research ethics.`,"1p4nw1tlqsq":"Remember the Yamane, Cochran and Hair rules, the 4 measurement scales and errors in questionnaire design.","23ok79vsotg":"What is Cochran's formula (1977) for sample size when N is unknown?",g6e516fntr:re,r43k8bd6vi:he,"20w771u534s":"A minimum ratio of 5 observations per measured variable (n ≥ 5 × number of observed variables) and an absolute minimum of n ≥ 100.",rc4n17ohc9:le,sxnco2l2fd:ce,xqx0buiy47:de,aa0h2gytj1:ue,"1gbmfeqhvnz":"Why should demographic questions (Age, Income) be placed at the end of the questionnaire?","2cy5py9u6qv":"So that respondents feel comfortable and are not defensive from the start, and fewer give up halfway.","16wxbat744g":"What is the Informed Consent principle in research ethics?","1lxxkd1esw0":"Participants are clearly told the purpose of the survey, are promised confidentiality and take part or withdraw entirely voluntarily.",bkqm7y2o0l:pe,"1dqn1hkwozz":"According to Yamane's formula ($n = \\frac{N}{1 + N e^2}$), with a population of $N = 1{,}000$ companies and an error of $e = 0.05$, what is the minimum sample size $n$?",f6mhuxd2um:me,"1vb2virq5q3":"Ordinal scale","28ldxpxieyu":"Interval scale",vb1zn5q6hf:fe,"2j120q4mms":"Nominal scale",jenwwhf3of:ge,"26vyvi2u2sl":'Which design error is in the survey item *"The shop staff give enthusiastic advice and the shop is clean"*?',ib23i9u4zo:ye,"2gob32qfrl8":"Convenience sampling error","18g63dzmsfj":"No ratio scale","1297vmra8ra":"The question is too short","2a9y04rp0zs":'The item combines 2 independent ideas ("enthusiastic advice" and "clean shop"); split it into 2 separate statements.',"2al17l2vwiy":"A research model has 30 observed variables for EFA. According to the minimum $5:1$ rule of Hair et al., how many valid responses are needed at least?","22ssdujmybu":"60 responses","43j2ih0nam":"100 responses","3ybmbunuyb":"150 responses","1ya26fw63zq":"300 responses","10bgnys2inv":"Minimum sample size $= 5 \\times 30 = 150$ observations.","1avylxy5v4w":"What is the main purpose of a Pilot Test with 15–30 respondents before the main survey?","1obsql0566n":"To replace the main survey completely in order to save money","1p745khs3ok":"To detect unclear or vague questions and technical errors in the form early, and to check scale reliability in a preliminary way","1bxa461k94h":"To raise the R-squared of the regression model","1zjsdgrdu1e":"To remove respondents with negative opinions","1dfs50r3lnj":"A Pilot Test helps refine the wording and question flow and detect errors before the survey is rolled out widely.",ogm9spifha:be,"25w60rtw83f":"Data Fabrication — a serious violation of scientific honesty",q24rmdcw0z:we,"25qyq63y6eg":"Violation of APA 7 formatting","15ctu6duj1t":"No screening question","1fw01o832mm":"Creating or duplicating data that are not real is Fabrication, which is strictly forbidden in scientific research.","1sxmg133gr2":"A model has 5 independent variables and 28 Likert items. The group expects 20% faulty responses. How many responses must be collected at least to be enough for both EFA (5:1 ratio) and regression (50 + 8m)?","1cdizizk9cd":"140 responses","1zuj6vvpjzd":"175 responses","1pxe5ruwm50":"113 responses","4yklnwm9rd":"168 responses","275a0m820cw":"EFA needs 140, regression needs 90, so take 140. Allowing for 20%: 140 / 0.8 = 175. If you multiply 140 by 1.2 you get 168, and after removing 20% only about 134 remain.","2ehp57u4oe8":"After running the regression, a group sees that if 12 responses are dropped the main hypothesis becomes statistically significant. What should it do?",rrbxsdyopg:ve,"1haavvh23rc":"Drop the 12 responses and collect another 12 until it works","2cpjt2ph6c0":"Change the answers in the 12 responses to the average level","1lgh9wgvnbl":"Keep the 12 responses if they do not break the removal criteria set beforehand","13o2j7gfqnr":"Removal criteria must be set beforehand and applied to every response. Removing responses according to the desired result is data manipulation.","8xk6jyzfyj":"Enter data into SPSS, detect errors, handle missing values and describe each type of variable correctly.","29msp8tjorw":`> Question for this lesson: **why do experienced people always look at the data for a long time before running any test?**

After this lesson you can clean a survey dataset and choose the right description for each variable *(CLO2, CLO3, CLO5)*.

## 1. Getting data into SPSS

SPSS has two windows: **Variable View** for declaring variables and **Data View** for seeing the figures. For each variable you declare: name, label, *Values*, *Missing* values and *Measure* (scale).

Three principles: keep the **original** unchanged, work on a copy, record every change. SPSS lets you save the *Syntax* so that all steps can be run again.

## 2. Exploring the data

Run a frequency table for every variable and look for:

- **Values out of range:** a 7 on a 5-point scale.
- **Logical contradictions:** 19 years old with 15 years of experience.
- **Missing values:** scattered or concentrated in one question?
- **Outliers:** very far from the rest.

> [!EXAMPLE] Example 1: Four oddities in 214 responses
> **Item HL2 has the value 55:** a typing error for 5. Compare with the original response and correct it.
> **Coffee spending of 2,000 thousand VND a week:** ask again if you can. If the person buys for the whole company, they are outside the population.
> **The income question is missing in 31 responses (14.5%):** systematic missingness, because people hesitate to answer. Do not fill in the mean yourself. Report it clearly and consider a separate analysis.
> **Item TT3 is missing in 2 responses:** very few; those responses can be left out of the calculation.
> **Rule:** an outlier is a **question**, not automatically an error.

**Reverse-worded items** must be reversed before calculation: on a 5-point scale, $x_{new} = 6 - x_{old}$. Forgetting this step makes the reliability of the scale drop sharply.

## 3. Describing qualitative data

Use frequencies, proportions and cross-tables. When comparing groups of different sizes, compare **proportions**, not counts.

## 4. Describing quantitative data

| Aspect | Measures |
| :--- | :--- |
| Centre | Mean, median, mode |
| Spread | Range, standard deviation, coefficient of variation |
| Shape | Skewness, kurtosis, histogram |

The **coefficient of variation** $CV = s/\\bar{x}$ helps compare the spread of variables with different units.

> [!EXAMPLE] Example 2: The same mean, different stories
> **Item A** (100 people): 100 people choose level 3. Mean 3.0, standard deviation 0.
> **Item B** (100 people): 50 people choose 1 and 50 people choose 5. Mean 3.0, standard deviation about 2.0.
> **If you report only the mean:** both are "neutral".
> **In reality:** item B shows that customers are split into two opposing camps. This is the most important finding of the survey.
> **Next step:** see where the two camps differ, for example new and old customers.

> [!TIP] Vietnam in focus: the mean hides the gap
> In 2025 the average income was 6.0 million VND per person per month. The 20% with the highest income reached 11.8 million and the lowest group 2.1 million.
> If your paper uses only the figure 6.0 to draw conclusions about purchasing power, you have skipped the most important part. Always report the spread or split into groups alongside the mean.
> Source: [National Statistics Office, 2025 Household Living Standards Survey (in Vietnamese)](https://www.nso.gov.vn/wp-content/uploads/2026/07/Thong-cao-bao-chi-ksms2025.pdf).

So why should you look at the data for a long time? Because the software also runs on wrong data and still prints very beautiful tables.

## Check yourself before the next lesson

On a 5-point scale, someone chooses 2 for the reverse-worded item "I feel it is a waste of money". What is the value after reversing?

*Answer: 4.*`,k4kfxtw4dk:ke,uqwoenwzr9:xe,"38p27pwnwm":"Remember the required test thresholds in SPSS: Alpha, Item-Total, KMO, Bartlett, Eigenvalue, TVE and Factor Loading.",sbmllz688k:Ae,"17i1cxa3zpm":"Overall Cronbach’s Alpha ≥ 0.70 (new exploratory work ≥ 0.60) and Corrected Item-Total Correlation ≥ 0.30.","26cam7t4xwa":"Within which range must the KMO coefficient in EFA lie?","12ecjkymuo0":"0.5 ≤ KMO ≤ 1.0 (the closer to 1 the better; with KMO < 0.5 the data are not suitable for EFA).","1g5iy1r53l5":"What Sig. value does Bartlett's test in EFA need?","1p1u6rwvzn6":"Sig. < 0.05 (reject the hypothesis H0 that the observed variables are uncorrelated in the population).","2e4hl7oej3q":"What are the thresholds for Eigenvalue and Total Variance Explained (TVE) in EFA?","1fkjiqh5m8i":"Eigenvalue ≥ 1.0 (stop extracting factors) and Total Variance Explained (Cumulative %) ≥ 50%.","24sp52n4irh":"What is the standard minimum Factor Loading?","7hm58ngng1":"Factor Loading ≥ 0.50 (with the usual sample size of 100–300); if a variable loads on 2 factors at once, the difference must be ≥ 0.30.",n44gjrrvv5:Te,"1be0dkhv7ta":"Convert the score with the formula X_new = 6 − X_old (1↔5, 2↔4, 3 unchanged) before running Cronbach’s Alpha and EFA.","1ri61bahhrx":"Tests how to read SPSS tables for descriptive statistics, Cronbach’s Alpha and Exploratory Factor Analysis (EFA).","1yq4wjl1amc":"When Cronbach’s Alpha is tested for 5 observed variables, variable `CL5` has `Corrected Item-Total Correlation = 0.18`. What should be done?","1so8jkrzr5e":"Put it straight into the regression without running EFA",cbmde8pz1c:qe,"1g39tcb3p63":"Remove variable CL5 because it is below the 0.30 threshold and run Cronbach’s Alpha again","1hxam2mheg0":"Double the scores of variable CL5",ht1teyst2y:Se,"1gfhtzvpvh7":"An EFA gives `KMO = 0.845` and `Bartlett’s Test Sig. = 0.000`. Which statement is correct?","1m2bakn7guf":"The model has serious multicollinearity",t6o2ybb671:Ce,"13nbkg6iv3t":"The data are not suitable for EFA","1yfdx9sxxek":"The sample size must be doubled at once","1abi0qfcdmn":"KMO = 0.845 (within [0.5, 1], very good) and Sig. < 0.05 show that the data meet the conditions for EFA.","1t3h93zfnar":"In EFA, what is the minimum required Total Variance Explained (TVE)?","2bb5b7ahdje":"According to Hair et al., total variance explained must be ≥ 50% for the extracted factors to explain enough of the variation in the data.",gx4gbe9wzb:$e,sc0s8901tj:Ee,yl7q3v4fc6:Ie,"294x23wlbcg":"An error in the regression standard error",pcy5steqmx:We,"8h24ockmbn":"The variable is Cross-loading with a difference of only 0.03 < 0.30; consider removing it",padiuazrji:je,"8tkm7oakxp":"A loading difference between 2 factors smaller than 0.30 violates discriminant validity (Cross-loading), so removal should be considered.","293yxinv1p3":'Which descriptive statistics are most suitable for reporting the variables "Gender" and "Area of residence" of the survey sample?',"1uzz7fmchii":"Standardised regression coefficient Beta","12avb4dx6m3":"Frequency and Percentage (%)","1ggkrsvse7":"The Durbin-Watson test","1wmxjeaf0k2":"Mean and Standard Deviation (SD)","3g6mm08lam":"Nominal/qualitative variables are described with a table of Frequency and Percentage.","1cwh4s4zv2h":"A 5-item scale has an Alpha of 0.81. Item NT4 has an item-total correlation of 0.46, and without NT4 Alpha would be 0.82. NT4 is the only item about information security. What should be done?",h5sbwmx3mc:ze,"41i27828cb":"Drop the whole scale because it has not reached 0.9","1a9f7wrpy8y":"Keep NT4 because it meets the 0.3 threshold and measures an important aspect",qzvcqlc67:Re,"1imo3ubxpih":"The scale is already satisfactory. A rise of 0.01 is not worth losing the security aspect, which would lower content validity.",h20y8sgbsb:Pe,"1rsd4wb7xg1":"The sample is too large; drop some responses",pdx8rndw54:Le,"182u3df7fv8":"The two items are the same; drop both","158sbl5uety":'The "doubt" item has not been reversed; reverse it and run again',"1ler2366bdm":"An item with the opposite meaning correlates negatively with the others, so Alpha falls sharply. Its score must be reversed before calculation.","1kul1cwtvnt":"Understand regression coefficients, least squares, multiple regression and dummy variables.","22jae4amdgl":`> Question for this lesson: **cafes with more staff have higher revenue. Does hiring more people raise revenue?**

After this lesson you can write a regression model, estimate a small example by hand and interpret coefficients correctly *(CLO2, CLO3)*.

## 1. What question does regression answer?

First there is **correlation**: the coefficient $r$, from −1 to 1, tells how strongly two variables vary together. **Regression** goes further: when X rises by one unit, by how much does Y change on average, **while other factors are held constant**.

$$Y = \\beta_0 + \\beta_1 X_1 + \\beta_2 X_2 + \\dots + \\beta_k X_k + \\varepsilon$$

- $\\beta_0$: the mean value of Y when every X is 0. It often has no practical meaning.
- $\\beta_j$: the change in Y when $X_j$ rises by one unit and the other variables stay the same.
- $\\varepsilon$: everything else that affects Y and is not in the model.

## 2. Least squares

The **OLS** method chooses the line for which the **sum of squared residuals** is smallest. With one independent variable:

$$b_1 = \\frac{\\sum (x - \\bar{x})(y - \\bar{y})}{\\sum (x - \\bar{x})^2} \\qquad b_0 = \\bar{y} - b_1 \\bar{x}$$

> [!EXAMPLE] Example 1: Estimating by hand with five weeks
> **Advertising spending X** (million VND): 2, 3, 4, 5, 6. **Revenue Y** (million VND): 11, 13, 16, 17, 23.
> **Means:** $\\bar{x} = 4$, $\\bar{y} = 16$.
> **Numerator:** $(-2)(-5) + (-1)(-3) + 0 + (1)(1) + (2)(7) = 28$. **Denominator:** $4 + 1 + 0 + 1 + 4 = 10$.
> **Result:** $b_1 = 2.8$ and $b_0 = 16 - 2.8 \\times 4 = 4.8$.
> **Equation:** $\\hat{y} = 4.8 + 2.8x$.
> **Reading:** spending 1 million VND more on advertising goes together with revenue that is 2.8 million higher on average.
> **Forecast for X = 4.5:** 17.4 million. You should **not** forecast for X = 50, because it is very far from the data.

## 3. Why is multiple regression needed?

Cafes with many staff are usually also **large** and in **good locations**. If only the number of staff is put into the model, its coefficient also carries the share of floor area and location. This is **omitted variable bias**.

The answer to the opening question: we cannot conclude that yet. Even with control variables, one-off survey data show only an **association**. High revenue may be what makes the owner hire more people. To speak of causation we need theory, a time sequence and ideally an experiment.

> [!EXAMPLE] Example 2: The coefficient changes when variables are added
> **Model 1:** revenue on number of staff. The coefficient is 12 million VND per person.
> **Model 2:** adds floor area and a street-front location. The staff coefficient falls to 3 million.
> **Interpretation:** most of the figure 12 actually belongs to floor area and location.
> **Consequence of believing model 1:** hiring one more person at a cost of 8 million a month and losing money.

## 4. Dummy variables

A nominal variable cannot be put directly into a regression. We create **dummy variables** that take the value 0 or 1. A variable with $m$ groups needs $m - 1$ dummy variables; the group left out is the **reference group**.

> [!TIP] Vietnam in focus: putting wage regions into a model
> From 01/01/2026 the monthly minimum wage is divided into 4 regions: region I 5,310,000 VND, II 4,730,000, III 4,140,000, IV 3,700,000 VND (Decree 293/2025/ND-CP).
> When studying the wages of shop staff, do not enter the region as 1, 2, 3, 4 like a number, because the distances between regions are unequal (580, 590 and 440 thousand VND). Create three dummy variables for regions II, III and IV with region I as the reference. Each coefficient is the difference from region I.
> Source: [LuatVietnam, regional minimum wage 2026 (in Vietnamese)](https://luatvietnam.vn/tin-van-ban-moi/chinh-thuc-tang-luong-toi-thieu-vung-cao-nhat-350000-dong-tu-01-01-2026-186-105235-article.html).

## Check yourself before the next lesson

The equation is: grade = 5.2 + 0.3 × hours of self-study. What grade is forecast for a student who studies 6 hours? And 30 hours?

*Answer: 7.0. For 30 hours the equation gives 14.2, which exceeds the grading scale and shows that you must not extrapolate.*`,"295w8zqtaj9":"Read three SPSS tables; use the t test, the F test, R squared and confidence intervals.",myfzgrtuw0:Oe,"10aerwbld4":"Fix in memory the B and Beta coefficients, the OLS method, dummy variables, adjusted R² and the F test.","14da6q2caow":"What does Adjusted R² = 0.625 mean?",aqrex0qvd2:Fe,"1wqsiqfxylb":"Which coefficient is used to compare how strongly the independent variables act?","2d38mkp3g7b":"The absolute value of the Standardized Coefficients Beta — |β*|. The variable with the largest |β*| has the strongest effect.","1rn9htba4uq":"In hypothesis testing (t-test) at the 5% significance level, when is the hypothesis accepted?",slorm9ldq3:Me,"2491nkwf37a":"What does the unstandardised regression coefficient B tell you?",jbl81exe84:De,"1vwozwajfqc":"By which criterion does the OLS method choose the regression line?","4p5anfyub0":"The smallest sum of squared residuals.",mtfk7iv7ub:Ne,"1d1hequerbr":"Three dummy variables. The group without a dummy variable is the reference group for comparison.","2atos3ueo1h":"Tests how to read the Model Summary, ANOVA and Coefficients tables and draw conclusions about hypotheses.",xedflmu424:Ve,"1uh8tiv7msh":"Because Adjusted R² adjusts for degrees of freedom, so that R² does not rise artificially when meaningless variables are added",vdh7vxxht6:He,"21ontlqz9e9":"Because R² cannot be used for Likert data","1l48acwi6f1":"Because Adjusted R² replaces the VIF test","1dt4im7678o":"R² always rises when a new variable is added, even a meaningless one; Adjusted R² penalises superfluous variables, so it reflects model fit more honestly.",tiwfi8pu7u:Be,"3p4x4hxnba":"They cannot be compared because $X_2$ has a negative sign","2f445t1iwr4":"Strength of effect is compared by the absolute value $|\\beta^*|$: $|-0.48| = 0.48 > 0.35 > 0.22$, so $X_2$ has the strongest effect (in the opposite direction).","26rr4sts2u2":'Hypothesis $H_2$ states "Perceived risk has a negative effect on Purchase intention". SPSS gives $\\beta^* = -0.31$, `Sig. = 0.004`. Which conclusion is correct?',"1lx7n2hy2ka":"Reject $H_2$ because the coefficient is negative","26q2wmtvaab":"There is not enough information to conclude","15vkr79rg3c":"Accept $H_2$ at the 5% (and 1%) significance level","1b546b27auc":"The sign of the coefficient must be changed to positive",vf2g5mtt09:Xe,"2acmrmfmc2y":"What does the F test in the ANOVA table check?","13guohrbjzm":"Whether at least one slope coefficient differs from 0","1bqhdiizgkc":"Whether the individual coefficients are equal to each other","1159by7upt8":"Whether the sample is random","1wjuwx6fkrb":"Whether the scale is reliable","1ekwemhsoe7":"The null hypothesis of the F test is that all slope coefficients equal 0. Individual coefficients are examined with the t test.","1z308btlf9":"Estimated equation: revenue = 20 + 3.5 × advertising − 1.2 × number of nearby competitors (million VND). A cafe spends 8 million on advertising and has 5 competitors. What is the forecast revenue?",ci39g6wnhg:_e,"2g3eeyv7pmw":"48 million VND",hc1kciwoio:Qe,wdth98ksog:Ge,"1qogvsih3qk":"20 + 3.5 × 8 − 1.2 × 5 = 20 + 28 − 6 = 42 million VND.",fdwg7amcqm:Ye,"2dlmgfbh62z":"The data do not give enough evidence to support the hypothesis; the small sample may be one reason",yzopqu87ix:Ue,omd45yqmx4:Ke,"27ejgq3wr6j":"The hypothesis is nearly right because 0.21 is fairly small","5cqbokh1f4":"Failing to reject the null hypothesis is different from proving it true. An unsupported hypothesis must still be reported.","1gbiua5sdei":"Variable X has a coefficient of 0.5 and a standard error of 0.4 in a sample of 150 people. The conclusion at the 5% level is:",bhskevobzc:Ze,faxu6oz336:Je,"1isksfxy4cv":"t = 0.2, so it is statistically significant",f4zomr6ng0:et,"26nyiew3p5i":"t = 0.5 / 0.4 = 1.25, below the critical value of about 1.98, so there is not enough evidence that the coefficient differs from 0.","2cgr2xi7r07":"Detect and treat multicollinearity, autocorrelation and heteroskedasticity.","28v5ah0vjw0":`> Question for this lesson: **a model has a very high R squared but no variable is significant. What is going on?**

After this lesson you can check for three common violations of assumptions and choose a suitable treatment *(CLO2, CLO3)*.

## 1. Why does a model need a check-up?

OLS gives trustworthy results when certain assumptions hold: a linear relationship, independent residuals, constant residual variance, and independent variables that do not share too much information. When they are violated, the software **still runs normally** and reports no error. You have to check for yourself.

| Violation | Main consequence | Detection tool |
| :--- | :--- | :--- |
| Multicollinearity | Unstable coefficients, large standard errors | VIF |
| Autocorrelation | Wrong standard errors, wrong conclusions are likely | Durbin-Watson |
| Heteroskedasticity | Wrong standard errors | Residual plot |

## 2. Multicollinearity

When two independent variables move closely together, the model cannot separate the contribution of each. It is like two people who always carry a table together: you know the table is lifted, but not who is stronger.

$$VIF_j = \\frac{1}{1 - R_j^2}$$

$R_j^2$ is the part of $X_j$ explained by the other independent variables. The usual threshold is a VIF below **5**; some texts use 2 or 10.

> [!EXAMPLE] Example 1: High R squared, no significant variable
> A model of revenue on **number of staff** and **total working hours**. $R^2 = 0.88$ and F is significant, but the Sig. values of the two variables are 0.31 and 0.27.
> **Check:** the two variables have a correlation of 0.97, so $R_j^2 = 0.941$.
> **VIF:** $1/(1 - 0.941) \\approx 17$. Severe multicollinearity.
> **Reason:** more staff naturally means more working hours. The two variables are almost one.
> **Treatment:** keep the variable with more theoretical meaning, here total working hours. Run again: the coefficient has a Sig. below 0.001 and $R^2$ is still 0.87.
> **No treatment is needed** if the variable with a high VIF is only a control variable, or if the goal is only forecasting.

## 3. Autocorrelation

The residual of one observation is related to that of another. It is common in **time data**: if this month sells better than forecast, next month usually does too.

$$d = \\frac{\\sum (e_t - e_{t-1})^2}{\\sum e_t^2}$$

$d$ lies between 0 and 4. Near **2** is fine, near 0 is positive autocorrelation and near 4 is negative. About 1.5 to 2.5 is usually accepted. A strict test uses a table of critical values.

> [!EXAMPLE] Example 2: Calculating Durbin-Watson for six months
> **Residuals:** 1, 2, 1, −1, −2, −1.
> **Successive differences:** 1, −1, −2, −1, 1. **Squares:** 1, 1, 4, 1, 1. **Sum:** 8.
> **Sum of squared residuals:** $1 + 4 + 1 + 1 + 4 + 1 = 12$.
> **Result:** $d = 8/12 \\approx 0.67$, positive autocorrelation.
> **By eye:** the first three months are positive, the last three negative. The model may be missing a seasonal factor.
> **Treatment:** add a seasonal or lagged variable, or use adjusted standard errors.

In a one-off survey the order of the rows has no meaning in time. If you rearrange the data, $d$ changes. So reporting Durbin-Watson for a cross-sectional survey carries little information, although many essay templates still require it.

## 4. Heteroskedasticity

The spread of the residuals is uneven. For example, people with low incomes spend in similar ways, while among people with high incomes some spend a lot and some save. Plot the residuals (ZRESID) against the predicted values (ZPRED):

- A random cloud around 0: fine.
- A **funnel** shape: heteroskedasticity.
- A **curved** shape: the relationship is not linear.

Heteroskedasticity **does not bias the coefficients**, but it makes the standard errors unreliable, and so also t and Sig. Treat it with *robust* **standard errors** or by taking the logarithm of a strongly skewed variable.

## Check yourself before the next lesson

64% of the variation in variable X is explained by the other independent variables. What is the VIF? Is it a worry?

*Answer: 1/(1 − 0.64) ≈ 2.78; below 5, so it is usually acceptable.*`,usrs9sbt62:tt,nikfi2hdqn:nt,"1eqza3g66p6":"Review VIF, Durbin-Watson, heteroskedasticity and time series.","2amyyei33op":"What is multicollinearity?",xtvfibl4ba:at,"19ecx9sheyf":"What are the formula and threshold for VIF?",rz7fn01gfq:st,"2gj2pyxchf7":"What is Durbin-Watson used to detect?","229kh55jmmd":"First-order autocorrelation of the residuals. Near 2 is fine, near 0 is positive, near 4 is negative.",x0skluuc1y:ot,"44j185d6yx":"Heteroskedasticity (non-constant error variance).","20g7rzd2adb":"What does heteroskedasticity distort?",ympstw6qqa:it,v390m5a29p:rt,"1n4i7hhvtgv":"A flow series measures results over a period and can be added up. A point-in-time series measures a state at one moment and cannot be added up.",ew9h6b9bq2:ht,t6q6db9cqu:lt,"1qj1jhdn565":"What is spurious regression?","36utvinlso":"Two series that both have a time trend give a high R² although there is no real relationship.",oh7d3i85te:ct,"22rp15ui2wk":"Independent variable $X_4$ has `VIF = 12.6`. Which violated assumption does this warn about?","1poy5conoeu":"The sample size is too small",jv7t5ap0cp:dt,"5ifb9bhoao":"Non-normal distribution of the dependent variable",eqgpcc62q2:ut,"1xjgye5d3lv":"VIF > 10 (or even > 5) shows that the independent variable has a very strong linear correlation with other independent variables (Multicollinearity).",y64hdgm21o:pt,p73flp746z:mt,t4rvy5kfpt:ft,pgdokf8jr9:gt,"11ldmmvlym1":"The model has heteroskedasticity","21z389wh1rl":"A Durbin-Watson value near 2.0 (within 1.5–2.5) shows that the residuals are independent and there is no first-order autocorrelation.","1mjh1yw4xxv":"On a Scatterplot of standardised residuals (`ZRESID`) against standardised predicted values (`ZPRED`), the points fan out in the shape of a funnel. Which phenomenon does this signal?",n06ru20d9r:yt,"1wuifrk8m50":"Low Cronbach’s Alpha","1w9mvbr6xzn":"The sample is too large",zuemxrky8t:bt,s045lyrqkt:wt,"1b8evrr4oqn":"Which indicator forms a point-in-time series?","2dk680bah56":"Advertising cost each quarter","27umqrulluj":"Revenue each month","6rp3n897kz":"Number of orders each week","25tnic3dktu":"Inventory on the last day of each month",cdr72yolmo:vt,"1mu9fw0nu58":"Inventory at the start of months 1, 2, 3 and 4 is 100, 120, 140 and 80 products. What is the average inventory in quarter I?","7n29393t53":"440 products","2d6bie4a1yo":"110 products","2676mpjjr8z":"About 116.7 products","1y5hlxgktbx":"About 146.7 products",ncyif9uamr:kt,"1vp9pkmbe6f":"A regression of the number of cafes on the number of mobile subscriptions over 15 years gives R² = 0.96 and Durbin-Watson = 0.3. What should be done?","134ggk57ahr":"Add independent variables until R² reaches 1","3kzt5yd3tx":"Suspect a spurious regression, switch to annual changes and check again","4bxr4mrk2c":"Ignore Durbin-Watson because R² is very high","1mmkyza0yn2":"Conclude that mobile subscriptions increase the number of cafes","1vco45b5hiw":"Two series that both rise over time easily create a spurious correlation. A high R² together with a very low Durbin-Watson is the typical warning sign.","16a4o0ormtf":'The variables "advertising spending" and "number of posts" have a VIF of 14. Both have a Sig. above 0.2 although the F test is significant. The most reasonable treatment is to:',"1gcdjuq8kjj":"Square both variables","15n94lod165":"Conclude that neither variable is important","5t0gt5ead7":"Change the significance level to 30%",tmk1dingu1:xt,sczr4je1nr:At,tpjpe69t2f:Tt,jxd90lx4zc:qt,zlqu9ajzfl:St,"14p137sca7g":`> Question for this lesson: **the hypothesis you care about most is not supported. Hide it or tell it?**

After this lesson you can write a discussion that links figures with theory and propose solutions in proportion to the evidence *(CLO2, CLO4, CLO5, CLO6)*.

## 1. Results and discussion are different

- **Results:** what the data show.
- **Discussion:** what that **means**, why, and what the reader should do.

A good discussion paragraph goes through four steps: restate the finding, compare it with the hypothesis and earlier studies, explain it, state the implication.

> [!EXAMPLE] Example 1: A four-step discussion paragraph
> **Finding:** time pressure is negatively related to repurchase intention (β = −0.20; p < 0.001).
> **Comparison:** the result supports H3 and fits the view that hurried decisions easily lead to regret (cite a real source).
> **Explanation:** a countdown clock may help close the order today, but buyers remember the feeling of being pushed.
> **Implication:** shops should weigh short-term revenue against customers coming back.
> **Limit:** the data come from a one-off survey, so causation cannot be confirmed yet.

## 2. When a hypothesis is not supported

The answer to the opening question: **tell it**. Hiding it distorts shared knowledge, and an unexpected result is often the most interesting part. Consider in turn:

1. **Measurement:** does the scale measure the right thing?
2. **Sample:** too small, or did everyone answer the same way?
3. **Context:** is there a reason why this place is different?
4. **Theory:** has a moderator been missed?

Two temptations to avoid: **trying many models and reporting only the beautiful one**, and **rewriting hypotheses after seeing the results** as if they had been predicted from the start.

> [!EXAMPLE] Example 2: Social influence is not significant
> **Result:** β = 0.05; p = 0.407. H4 is not supported.
> **Weak explanation:** "Because students did not answer seriously." There is no evidence.
> **Explanation 1:** the dependent variable is the intention to buy **again**. Once people have their own experience, the opinions of others may matter less.
> **Can it be checked?** Yes. Separate one-time buyers from repeat buyers and compare.
> **How to write it:** "One possibility is... Future research should test this by comparing new and returning customers."
> **This is where creativity lies:** an "ugly" result has just suggested a new research question.

## 3. From coefficients to solutions

Solutions must **come out of the results**. If the paper did not study price, do not propose a price cut.

| Result | Vague solution | Well-founded solution |
| :--- | :--- | :--- |
| Trust is strongest | "Trust needs to be raised" | Show the seller's real name and the return policy right on the livestream screen |
| Description has an effect | "Improve descriptions" | Read out measurements and materials, show the item in ordinary light |
| Pressure has a negative effect | "Reduce pressure" | Replace the countdown with the right to hold the price for 24 hours |

When setting priorities, do not look only at β. Look also at the **current mean score**. A factor with a strong effect that already scores 4.6/5 has little room for improvement. A factor with a medium effect that scores only 2.8/5 may be worth doing first.

> [!TIP] Vietnam in focus: percent or percentage points?
> According to the National Statistics Office, the foreign-invested sector accounted for 77.3% of export turnover in 2025 and 80.7% in the first 9 months of 2026.
> The share rose by **3.4 percentage points**. Writing "rose by 3.4%" is wrong, because in percent the increase is about 4.4%. Besides, one figure covers a whole year and the other 9 months, so the discussion must state this difference.
> Source: National Statistics Office, [2025 report (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/) and [report on the first 9 months of 2026 (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/).

## 4. Stating limitations properly

A good limitation states its **effect** on the conclusion and how to overcome it: "The sample consists mainly of first-year students, so price sensitivity may be higher than among students in general. Future research should stratify by year of study." The sentence "due to limited time and knowledge" does not help the reader at all.

> [!WARNING] Common mistakes when presenting results
> **Leaving non-significant variables out of the table.** They must be kept and discussed.
> **Interpreting β as a percentage contribution.**
> **Proposing solutions for factors that were not studied.**

## End-of-chapter self-check

Trust has β = 0.38 and a mean of 4.5/5. Product description has β = 0.21 and a mean of 2.9/5. Which factor should come first?

*Answer: there is reason to put product description first because it has much room for improvement, while keeping trust steady. This reasoning must be stated clearly.*

---

### Open resources for further reading
- [APA Style, guidelines for tables and figures](https://apastyle.apa.org/style-grammar-guidelines/tables-figures).
- [Social Science Research, Bhattacherjee](https://digitalcommons.usf.edu/oa_textbooks/3/), the chapter on quantitative analysis.`,"2ffq4cv1p5p":"Review how to build tables, write equations and discuss results.",soavaok5mb:Ct,s39jn8q9oz:$t,"2dzv2zavemk":"When do you use the unstandardised equation?","26pi57zns23":"When forecasting or interpreting in the real units of the variables.","2d4hq29zwde":"When do you use the standardised coefficient β?",kgksrobby0:Et,m92cjxx74d:It,x4czhz4k31:Wt,zwnbm3qpk1:jt,"268ewkgdj3z":"Restate the finding, compare it with the hypothesis and earlier studies, explain it, state the implication.","11eicjrl56s":"Why must unsupported hypotheses be reported?",u26suhlprz:zt,"1fi9is5pa2a":"Tests reading tables, writing equations, discussing and proposing.","1etvm06las0":"Which information is NOT needed in a table of regression results?",mf0zv61be6:Rt,oalpxk0xow:Pt,"1pr7scpww2c":"The p value","1fq0duprkn3":"Sample size and R²",s58qtjkmty:Lt,"1xysh3vdn11":"B for trust is 0.41, and both variables are measured on a 5-point scale. Which interpretation is correct?","26h8h49oeh2":"When trust rises by 1%, intention rises by 0.41%","2ql3yucdr5":"Trust explains 41% of intention","1wnf27gymha":"When trust rises by 1 point, intention rises by 0.41 points on average, other factors staying the same","1y73kcwbi9z":"41% of customers have trust",tu6gftuzbl:Ot,j811aoe0pw:Ft,"9knzrixxuz":"X1 and X3","1az8u4bttt0":"Only X1","1i3pio7071":"All three","1pn8qf4ip3i":"X1 and X2",qrwdh609c1:Mt,sch4ekwuad:Dt,"279g433twgx":"Cut the price of every product by 20%",i96mgajiy3:Nt,"2beyi45g458":"Change the brand logo",g7kpijhnju:Vt,"13seizkwfal":"Solutions must come from the factor studied and be specific enough to carry out. Price and logo are not in the model.","897p5uztal":"A group tried 9 models and only one makes every variable significant. The honest way to report is to:","1kmhyfjs9ry":"Rewrite the hypotheses to match the most beautiful model",d56i1175uf:Ht,iqlnaljaoy:Bt,"3rnx5x7m8g":"Write that the group ran only one model","2bftllgoalr":'With many attempts, a "beautiful" result will turn up by chance. Readers need to know this in order to judge correctly.',"1llex86veyo":"A factor was expected to matter but is not statistically significant. Which response shows creative thinking in research?","4dion2ct5d":"Offer an explanation that can be tested and propose a new research question","1etiay8rgso":"Conclude that the theory is completely wrong","2dq51xb05w5":"Delete that factor from every part of the report","1cbwe255l0b":"Change the scale until it becomes significant",ozjidfnzrk:Xt,"2nrmm0koz4":"Distinguish types of report, write in IMRaD form, write clear sentences and paragraphs, prepare an abstract.","1235bcbcef":`> Question for this lesson: **the director has 3 minutes, the lecturer has 30. Should you give them the same report?**

After this lesson you can choose a structure that suits the reader and write a complete abstract *(CLO4)*.

## 1. Types of report

| Type | Reader | Focus |
| :--- | :--- | :--- |
| Academic report | Lecturers, researchers | Theory, method, rigour |
| Management report | Leaders | Conclusions, solutions, costs |
| Research article | The professional community | New contribution, concise |
| Slides | An audience | One idea per page |

The answer to the opening question: no. For the same study, the version for the director starts with the **conclusion**, and the version for the lecturer starts with the **question and the gap**.

## 2. The IMRaD framework

- **Introduction:** why it is worth studying, what is missing, what this paper does.
- **Methods:** enough detail for others to repeat the study.
- **Results:** what the data show, with no discussion yet.
- **Discussion:** meaning, comparison, implications, limitations.

The course essay uses 5 chapters: introduction; theoretical basis and model; methods; results; discussion and conclusion. In essence it is still IMRaD.

**The writing order should differ from the reading order.** Write the methods first, then results, discussion, introduction and **the abstract last**.

> [!EXAMPLE] Example 1: An abstract with all five ideas
> **Background:** "Livestream selling is growing fast, but few studies look at what makes customers come back."
> **Objective:** "This study examines the influence of four factors on students' repurchase intention."
> **Method:** "Survey data from 220 students in Ho Chi Minh City, chosen by convenience sampling, were analysed with multiple regression."
> **Results:** "Trust has the strongest relationship (β = 0.38), followed by product description (0.21) and time pressure (−0.20). Social influence is not statistically significant."
> **Implication:** "Sellers should give clear information and limit countdowns."
> **In total** about 100 words. It has figures and the limits of the sample, and no superfluous sentences such as "this topic is very urgent".

## 3. Writing sentences and paragraphs

- One paragraph, one idea. The first sentence states the main idea.
- Sentences should be under 30 words.
- Clear verbs: "The group surveyed 220 students" instead of "The conducting of a survey was carried out".
- One concept, one name. Do not write "trust" in one place and "confidence" in another.
- The level of certainty matches the method: "is related to" instead of "causes" when the data come from a one-off survey.

> [!EXAMPLE] Example 2: Editing a passage
> **First version:** "It can be seen that through the analysis of the figures, trust is an extremely important factor and it has been proved that it causes a very large increase in repurchase intention."
> **Faults:** more than 30 words; "extremely" and "very large" without numbers; "proved" and "causes" go beyond the evidence.
> **Edited version:** "Trust has the strongest positive relationship with repurchase intention (β = 0.38; p < 0.001)."
> **Result:** less than half the length, more accurate and checkable.

## 4. Checking consistency

Read only the introduction and the conclusion. Is each research question answered? Are the numbers in the abstract, tables and conclusion the same? This is the most common fault when group members each write a part.

## Check yourself before the next lesson

In which part should the sentence "This result is in line with earlier studies and suggests that..." appear?

*Answer: the discussion, because it already compares and interprets.*`,"1wgzwg3d6n2":"Cite in APA 7, present tables to the standard, avoid plagiarism and finish the essay.","1dk1hld7kit":`> Question for this lesson: **you have rewritten a passage in your own words. Do you still need to give the source?**

After this lesson you can cite correctly in APA 7, present standard tables and check the integrity of your paper before submitting *(CLO4, CLO5)*.

## 1. In-text citations

| Situation | In parentheses | In the sentence |
| :--- | :--- | :--- |
| One author | (Davis, 1989) | Davis (1989) |
| Two authors | (Bougie & Sekaran, 2020) | Bougie and Sekaran (2020) |
| Three or more authors | (Hair et al., 2019) | Hair et al. (2019) |
| Organisation | (National Statistics Office, 2026) | National Statistics Office (2026) |
| Direct quotation | (Davis, 1989, p. 320) | add the page number |

The answer to the opening question: **yes**. Paraphrasing still uses someone else's **idea**. Only common knowledge such as "Ho Chi Minh City is a populous city" needs no source.

## 2. The reference list

Arrange it alphabetically, with a hanging indent from the second line. The principle is a **one-to-one match**: a source that is in the text is in the list, and vice versa.

> [!EXAMPLE] Example 1: Three common types of source
> **Article:** Davis, F. D. (1989). Perceived usefulness, perceived ease of use, and user acceptance of information technology. *MIS Quarterly, 13*(3), 319–340.
> **Book:** Bougie, R., & Sekaran, U. (2020). *Research methods for business: A skill-building approach* (8th ed.). John Wiley & Sons.
> **Vietnamese names:** many universities give the full name, for example "Tran Tien Khai. (2014). *Phuong phap nghien cuu kinh te: Kien thuc co ban* [Economic research methods: Basic knowledge]. NXB Lao dong – Xa hoi."
> **In the reference list, "et al." does not replace the list of authors.** For a source with two to 20 authors, list them all.
> **Check your faculty's rules** on Vietnamese names and apply them consistently throughout.

> [!TIP] Vietnam in focus: citing figures from the statistics agency
> When you use the 8.02% growth figure for 2025, cite the original report directly: National Statistics Office. (2026). *Bao cao tinh hinh kinh te – xa hoi quy IV va nam 2025* [Report on the socio-economic situation in quarter IV and the year 2025], with the link.
> Do not cite a news site that reposted it. News sites may round figures or lose the notes. In addition, figures may be updated later, so for content that changes often, add the date of access.
> Source: [National Statistics Office, 2025 report (in Vietnamese)](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/01/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iv-va-nam-2025/).

## 3. Tables and figures

- The table number and title go **above** the table. In APA 7, figure titles also go above.
- Use horizontal lines only.
- Every table must be **mentioned** in the text before it appears.
- The text states the most important point and does not read out every cell.

## 4. Plagiarism and its less expected forms

- Copying word for word without a source.
- Changing a few words and calling it a paraphrase.
- Reusing your own work from another course without permission.
- Citing a source you have not read.
- Putting a document invented by AI in the reference list.

> [!EXAMPLE] Example 2: What is a real paraphrase?
> **Original sentence (hypothetical):** "Consumers tend to value delivery speed highly when buying essential products."
> **Plagiarism:** "Customers have a tendency to value delivery speed highly when buying essential goods." Only a few words are changed.
> **A good paraphrase:** "For goods needed at once, delivery time may matter more than price (Author, year)." This is right only if the source really compares with price.
> **So the accurate version is:** "The more urgent the need, the more buyers value receiving goods quickly (Author, year)."
> **Tip:** read it, close the document, write in your own words, then open it again and compare the ideas.

Similarity software only detects identical wording. A low rate does not prove that a paper is honest, and a high rate may come from the reference list.

## 5. Checks before submitting

1. Each objective has a matching result.
2. The figures in the paper match the SPSS file in the appendix.
3. Citations and the reference list match, and every source can be opened.
4. The appendix has the questionnaire, the codebook and the SPSS output.
5. Respondents' personal information has been removed from the data submitted.
6. State each member's contribution and how AI was used.
7. Someone who has not read the paper reads it from beginning to end.

> [!WARNING] Common mistakes when submitting an essay
> **Pasting SPSS screenshots** instead of tables.
> **Solutions unrelated** to the results.
> **Three different figures in three places** because each member wrote a part from a different run.

## End-of-chapter self-check

An article by three authors, Hair, Risher and Ringle, in 2019. How do you write the first citation in parentheses?

*Answer: (Hair et al., 2019). With three or more authors, use "et al." from the first citation.*

---

### Open resources for further reading
- [APA Style, official site](https://apastyle.apa.org/).
- [Zotero](https://www.zotero.org/), free software for managing citations.`,"29ka8kothtf":"Remember the IMRaD structure, how to write an Abstract, the APA 7 rule for 3+ authors, table format and how to avoid plagiarism.","183ccozn1i8":"Which 4 parts make up the IMRaD structure of a scientific article/research report?","22eo6acn92u":"Introduction, Methods, Results, and Discussion (with the Conclusion).","1ea7cfshnbm":"In APA 7, how is a source with 3 or more authors cited in the text?",nnejyk23e3:_t,wel0gla61:Qt,"1dme1c27xxm":"The table number and title go ABOVE the table; use only minimal horizontal lines (no vertical lines).",dtbblmen2v:Gt,s0kztmm3qa:Yt,ojeozh7h7y:Ut,"1ogg5mv8zqo":"Every document cited in the text must appear in the Reference List and, conversely, documents that are not cited are not listed.","7uwjotvug6":"How is a standard APA 7 Reference List arranged?","1wwmpmk7x38":"In alphabetical order A–Z by the surname of the first author, with a hanging indent (0.5 inch).",l4xwxyvsi3:Kt,y46p097m0h:Zt,yb4gva4oa7:Jt,"1iz124wplao":"Abstract","130dwybulvu":"Methods","144k0m7pr6h":"Theoretical basis",nkwkkqkro5:en,gdtgoe3hse:tn,f7icbl5qdh:nn,"1lje1iegfni":"Introduction","6qan1scl30":"This sentence only states what the data show, without explaining or comparing, so it belongs to the results.","22nii74oueu":"Which case is still plagiarism?","1rx8992ym7j":"Stating the group's own idea drawn from the group's own data","8mq241p3n8":"Writing that Ho Chi Minh City is a city in Vietnam without giving a source","12ucry82o9t":"Quoting word for word in quotation marks with the source and page number","262of9etmvx":"Paraphrasing another author's idea in your own words without giving the source","1wgdl6wmsj5":"Using someone else's idea requires a source even if the wording has changed. Common knowledge and the group's own findings do not.","1quc2f85wcw":"The data come from a one-off survey; the coefficient is positive and significant. Which conclusion is most suitable?","3so0kgghts":"Service quality causes the loyalty of every customer","1bsok8aeaxv":"When service improves, loyalty is certain to rise",pepw72mn8r:an,"15sma2418xe":"The study has proved that service determines loyalty",rglw8j6ybm:sn,k81vwvvxj7:on,"243wedkgerw":"Not cite this article and find another source that it has been able to open and read",f7ecynth5g:rn,jftb3wj0f3:hn,ld0sbb1t1d:ln,"1l9go2nyzmp":"AI often attaches real authors' names to articles that do not exist. Cite only sources that have been verified.","1m9zkwhwc5k":"In APA 7, how is a 2026 report of the National Statistics Office cited in parentheses?","66mf5pb8dj":"(National Statistics Office, 2026)","1urk3ethm8q":"(Socio-economic report)","143jmzicpqb":"The organisation is used as the author, with the year. The link goes in the reference list.",me4s72t5gy:cn,"1kzu13566ax":`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Final Essay Requirements (50% of the Total Grade • Contributes to CLO1, CLO2, CLO3, CLO4, CLO5, CLO6)
Complete the full **Research Report** for the project presented in Chapter 3:
- **Standard structure**: Cover page → Abstract (*Abstract*) → Table of contents → Chapter 1 (Introduction) → Chapter 2 (Theoretical basis & Model) → Chapter 3 (Methods & Questionnaire) → Chapter 4 (SPSS/Excel results: Descriptives, Cronbach’s Alpha, EFA, Regression, Assumption tests) → Chapter 5 (Discussion & Managerial implications) → References (APA 7) → Appendices (Questionnaire & SPSS output).
- **Presentation rules**: Tables in standard APA 7 form (no raw SPSS screenshots), 1–1 match of citations, no plagiarism.
- **How to submit**: Paste a Google Docs / Google Drive link containing the report file in PDF/DOCX and the clean dataset.`,bv2tfhdxp4:dn,"20lrluvpcu6":"Complete layout with a sensible balance between theory, method and analysis of results.",e5453rfjit:un,"16u58mngxmi":"The quantitative/mixed research process is followed correctly with no testing step missing.","27swyy2pdm4":"Reasoning (Tight, logical, explained on a scientific basis)","2c3yo6t31jf":"Interprets the results in connection with the underlying theory and compares them with earlier studies.","1dfoabdo87r":"Conclusions & Managerial implications (Consistent with the quantitative results)",a8b7ua8gfv:pn,"25rmihmr9k4":"Proper presentation (Font, alignment, APA 7 tables, no spelling mistakes)","13awdn1wru5":"Professional presentation, accurate APA 7 citations, no typing errors.","1r1ro1iltfv":"Timed quiz covering the whole course (CLO1–CLO5), from Methodology to SPSS and APA 7.",hskqw1ami5:mn,"1ns7gl0c3hp":"Historical case study","1caal6yhq44":"Pure interpretation",o4hvegpm9k:fn,"28z9dcwogfq":"Which sampling method is a Probability Sampling method and ensures that each subgroup of the population is represented?","1zb9pudhi9i":"Convenience sampling","29yf5ahjf3c":"Stratified Sampling",rl7axhv7f0:gn,ipyh0t53f6:yn,"270bcju3ajb":`In the model "Digital training → Employees' digital capability → Work performance", what type of variable is "Employees' digital capability"?`,"2a2o3k0dfsc":"Nominal variable","1m5v0fz1k21":"Employees' digital capability transmits the effect of Digital training to Work performance → Mediator.","25w5mo3gpi4":"According to Cochran's formula ($Z = 1.96, p = 0.5, e = 0.05$), what is the minimum sample size when the population size $N$ is unknown?","1q6lcadgk5i":"Which scale has an absolute zero that allows comparison of how many times larger one value is (e.g. revenue of 2 billion is twice 1 billion)?",epon2mgmnb:bn,euxh29mps1:wn,oce8zas10z:vn,"1eel6yxp1p9":"Interval","1986jbq0ig2":"The Ratio scale has an absolute zero and is the highest level of measurement.",fstbpbdmzs:kn,"8lw5yz6wro":"Alpha ≥ 0.99 and VIF > 10","28tvm24dd36":"Sig. Bartlett > 0.05 and Eigenvalue < 1",top2fjjens:xn,"1ev649erbq4":"Alpha ≥ 0.70 and Corrected Item-Total Correlation ≥ 0.30",xvr1isqv3i:An,"2bndctc0wye":"Which set of EFA figures MEETS the standard for moving on to regression analysis?","1ggxc98rzc1":"KMO = 0.81, Sig. = 0.000, Eigenvalue = 1.24, TVE = 64.5%, every Factor Loading ≥ 0.55",ha16ory9ok:Tn,"3avzgd16se":"This set meets every threshold: KMO ∈ [0.5, 1], Sig. < 0.05, Eigenvalue ≥ 1, TVE ≥ 50% and Loading ≥ 0.50.",njpw0nj3fu:qn,"1vrwlzzs3db":"VIF measures how much variance is inflated by multicollinearity (VIF < 2 or < 5 is satisfactory).","1vl0v5iqpc8":"The ANOVA table of a regression has `Sig. F = 0.000` and `Adjusted R² = 0.58`. Which statement is accurate?","11pom517vb":"The regression model fits the data and explains 58% of the variation in the dependent variable","12xx9oukfy6":"The model has autocorrelation",x3fhug3zpi:Sn,"24u3ua94olv":"58% of the survey responses are faulty","1jqm2yasnjx":"Sig. F < 0.05 shows that the model as a whole is statistically significant; Adjusted R² = 0.58 corresponds to 58% of the variance explained.","1bi6alpwifo":"In APA 7, what is the correct in-text citation from the first mention for an article by 4 authors (Hair, Black, Babin, & Anderson, 2019)?","2767cvs9x1x":"(Hair & colleagues, 2019, pages 1–500)","2ahppow812t":'APA 7 requires "et al." from the first citation for documents with 3 or more authors.',"14f1quqcvoa":"When presenting a standard APA 7 table of regression results in an essay, which rule is correct?","1e5yukyjh87":"Put the table title below the table and fill every cell with bright colours","6s5r0yr3ok":"Put the table title above the table, use only minimal horizontal lines and note statistical significance at the foot of the table","1vf0dxqc40b":"Take a screenshot of the SPSS table and paste it straight into the report",u95w0lha5h:Cn,mg06ki4o8z:$n,d6mvag01cz:En,j3kp7wy9fx:In,fi5xks5iwm:Wn,"1qw04gya6kf":"Copying the theoretical basis word for word from an old thesis without giving the source","218qpzvmlmd":"Using AI to create a reference list without checking whether the articles are real",bzv7kmiapk:jn,"249o1kaxa5q":"Results: X1 has B = 0.60, β = 0.18; X2 has B = 0.20, β = 0.35; both p < 0.01. Which conclusion is correct?","1tby3nhvlco":"The two variables have the same effect because both are significant",n80pguqii5:zn,"25kw6m5tdxb":"X1 has a stronger effect because its B is larger","1z1h90krwg8":"X2 has a stronger effect when compared by the standardised coefficient","23m2xizmsiw":"Variables with different units or spread must be compared with β. 0.35 is larger than 0.18.","11a3noqoh5m":'How should the topic "Factors affecting customers" be changed so that it can be researched?',"772qp5vtmv":"State clearly which factors, which outcome, which population and which scope","1yetooz9lcr":"Increase the number of factors to 15",xqyne9zsh4:Rn,dnal05vnnu:Pn,"1w37cygo15i":"The topic lacks independent variables, a dependent variable, a population and a scope. Adding a place is not enough to clarify what is to be measured.","6uk4bd4wkx":'The group leader suggests filling in 30 more responses "to make up 200" because the deadline is near. The right way to handle this is to:',"15n9ejmxoj0":"Write 200 responses in the report but use only 170","1wtwqv2p2tg":"Fill in 30 responses but choose the levels at random","1vrydhf9g87":"Analyse the 170 real responses and state the sample size among the limitations",pibakoa1d2:Ln,"2jf120nwgu":"Fabricating data is the most serious violation. 170 real responses are still enough for many models; just present them honestly.","2b7okx7qleh":"In the rotated EFA matrix, an item loads 0.55 on factor 1 and 0.50 on factor 2. The most suitable step is to:",vxcww1thp2:On,r74p1g042y:Fn,"211vtbnwh7w":"Double the item's score to raise its loading","2c4un2i17zy":"Reread the content of the item, consider dropping it, then run again","1stklipza3q":"This is cross-loading. The decision must combine figures and content, and variables are dropped only one at a time."};export{Z as a0gw7cep33,pn as a8b7ua8gfv,ue as aa0h2gytj1,Fe as aqrex0qvd2,v as au7g3wxu4e,L as b4ykjgy6qq,Ze as bhskevobzc,pe as bkqm7y2o0l,ae as bts72sxpyy,dn as bv2tfhdxp4,jn as bzv7kmiapk,D as c1j7f5caq5,qe as cbmde8pz1c,vt as cdr72yolmo,f as cf8ohe35pm,_e as ci39g6wnhg,Ht as d56i1175uf,g as d5rk1fmvf0,En as d6mvag01cz,U as d8b3lnmvte,r as d9jelvhg6z,Q as dcavn20zka,Mn as default,Pn as dnal05vnnu,o as dp0l4aircf,Gt as dtbblmen2v,I as dvxeg46c41,P as dw232l1q26,te as e30mnuepq6,F as e4e225xsrk,un as e5453rfjit,X as ea2fzi114b,h as efuphtoeny,bn as epon2mgmnb,ut as eqgpcc62q2,wn as euxh29mps1,ht as ew9h6b9bq2,et as f4zomr6ng0,me as f6mhuxd2um,rn as f7ecynth5g,nn as f7icbl5qdh,Je as faxu6oz336,Ye as fdwg7amcqm,Wn as fi5xks5iwm,q as fktri2rgox,k as fmvk2trxv0,kn as fstbpbdmzs,l as fws15ljzhq,re as g6e516fntr,Vt as g7kpijhnju,u as g7llw47fbm,tn as gdtgoe3hse,O as gfvoa575uy,$e as gx4gbe9wzb,Pe as h20y8sgbsb,B as h2m0etjttd,ze as h5sbwmx3mc,C as h7d7v0pfgv,M as h9c3gnwxbb,Tn as ha16ory9ok,Qe as hc1kciwoio,Y as hfb7is8d7c,mn as hskqw1ami5,Se as ht1teyst2y,Nt as i96mgajiy3,ye as ib23i9u4zo,yn as ipyh0t53f6,Bt as iqlnaljaoy,In as j3kp7wy9fx,Ft as j811aoe0pw,De as jbl81exe84,ne as jbpn32i9ap,ge as jenwwhf3of,hn as jftb3wj0f3,dt as jv7t5ap0cp,qt as jxd90lx4zc,ke as k4kfxtw4dk,_ as k4y0ma4v32,on as k81vwvvxj7,Et as kgksrobby0,a as kmefdxiqz2,Kt as l4xwxyvsi3,ln as ld0sbb1t1d,G as lkk400s1zd,s as lpk9xi6btb,w as m2n2gtgpyu,It as m92cjxx74d,cn as me4s72t5gy,Rt as mf0zv61be6,$n as mg06ki4o8z,Ne as mtfk7iv7ub,Oe as myfzgrtuw0,yt as n06ru20d9r,Te as n44gjrrvv5,zn as n80pguqii5,kt as ncyif9uamr,nt as nikfi2hdqn,qn as njpw0nj3fu,en as nkwkkqkro5,_t as nnejyk23e3,fn as o4hvegpm9k,Pt as oalpxk0xow,vn as oce8zas10z,be as ogm9spifha,ct as oh7d3i85te,Ut as ojeozh7h7y,Ke as omd45yqmx4,i as opxyqjt7su,Xt as ozjidfnzrk,mt as p73flp746z,je as padiuazrji,We as pcy5steqmx,Le as pdx8rndw54,an as pepw72mn8r,gt as pgdokf8jr9,Ln as pibakoa1d2,x as pjyxq6do3c,we as q24rmdcw0z,Mt as qrwdh609c1,j as qyoototrag,Re as qzvcqlc67,he as r43k8bd6vi,Fn as r74p1g042y,le as rc4n17ohc9,z as rcxkv1zwsd,sn as rglw8j6ybm,gn as rl7axhv7f0,ve as rrbxsdyopg,c as ruz5k5hedl,st as rz7fn01gfq,wt as s045lyrqkt,Yt as s0kztmm3qa,$t as s39jn8q9oz,K as s3lpruf32g,Lt as s58qtjkmty,Ae as sbmllz688k,Ee as sc0s8901tj,Dt as sch4ekwuad,At as sczr4je1nr,Me as slorm9ldq3,Ct as soavaok5mb,ce as sxnco2l2fd,t as t0k9n79jbc,ft as t4rvy5kfpt,Ce as t6o2ybb671,lt as t6q6db9cqu,T as t9k9gweixn,A as tfe0umh2rk,Be as tiwfi8pu7u,xt as tmk1dingu1,xn as top2fjjens,Tt as tpjpe69t2f,ee as tteqv12qrs,Ot as tu6gftuzbl,zt as u26suhlprz,n as u4ltzinf0i,Cn as u95w0lha5h,se as upgrog8xum,xe as uqwoenwzr9,tt as usrs9sbt62,S as utcpg8mycv,y as utsoxdj424,N as uzkvpqmzkr,rt as v390m5a29p,b as v4d7pqzawq,fe as vb1zn5q6hf,H as vbygyw30xg,He as vdh7vxxht6,ie as vedliz3smv,Xe as vf2g5mtt09,W as vjs5ert7v,On as vxcww1thp2,e as w1z4hppmf6,Ge as wdth98ksog,Qt as wel0gla61,m as wobl5xixfz,R as wwqnz7j3wm,ot as x0skluuc1y,Sn as x3fhug3zpi,V as x3s21fj8p4,Wt as x4czhz4k31,Ve as xedflmu424,de as xqx0buiy47,Rn as xqyne9zsh4,at as xtvfibl4ba,An as xvr1isqv3i,Zt as y46p097m0h,pt as y64hdgm21o,E as y969e7wgm0,Jt as yb4gva4oa7,Ie as yl7q3v4fc6,it as ympstw6qqa,p as yoctdmicwg,J as yqdgry462j,Ue as yzopqu87ix,d as z0gy2rajgm,$ as zfgrgt94sm,St as zlqu9ajzfl,bt as zuemxrky8t,jt as zwnbm3qpk1,oe as zz011anz77};

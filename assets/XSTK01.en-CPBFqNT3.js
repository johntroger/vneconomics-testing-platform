const e=`> Lesson question: **a 4-digit PIN has 10,000 possibilities. If you only use 4 different digits, how many are left, and is the PIN easier to guess?**

After this lesson, you can choose and use the addition rule, the multiplication rule, permutations, arrangements and combinations correctly *(CLO1, CLO2)*.

## 1. Two counting rules

- **Addition rule:** the job has separate **options** and you pick only one. With $m$ ways in the first option and $n$ ways in the second, there are $m + n$ ways.
- **Multiplication rule:** the job has **steps** that follow each other, and you must do all of them. With $m$ ways for step one and $n$ ways for step two, there are $m \\times n$ ways.

Key words help: "or" usually means add, "and then" usually means multiply. For example, a food stall has 3 rice dishes, 4 noodle dishes and 5 drinks. Choosing **one dish** gives 3 + 4 = 7 ways. Choosing **one dish and then one drink** gives 7 × 5 = 35 ways.

## 2. Four formulas to remember

First, a **factorial** is $n! = 1 \\cdot 2 \\cdot 3 \\cdots n$, and by convention $0! = 1$.

| Name | When to use | Formula |
| :--- | :--- | :--- |
| Permutation | Put **all** $n$ items in order | $P_n = n!$ |
| Arrangement | Choose $k$ of $n$, order **matters**, no repeats | $A_n^k = \\frac{n!}{(n-k)!}$ |
| Combination | Choose $k$ of $n$, order **does not matter**, no repeats | $C_n^k = \\frac{n!}{k!(n-k)!}$ |
| Arrangement with repeats | Choose $k$ times from $n$, order matters, repeats **allowed** | $n^k$ |

The two middle formulas are linked: $A_n^k = C_n^k \\cdot k!$. The reason is that each group of $k$ items can be put in order in $k!$ ways. English books often write a combination as $\\binom{n}{k}$.

## 3. Two questions that choose the formula

1. **If you swap two items, is it a different result?** If yes, use a permutation or an arrangement. If no, use a combination.
2. **Can an item be used again?** If yes, use $n^k$.

Choosing a class president and a vice president from 40 people is an arrangement, because swapping roles matters: $A_{40}^2 = 40 \\times 39 = 1{,}560$. Choosing 2 people for cleaning duty is a combination: $C_{40}^2 = 780$.


> [!EXAMPLE] Example 1: A 4-digit PIN
> **Repeats allowed:** each position has 10 choices, so there are $10^4 = 10{,}000$ PINs.
> **Four different digits:** $A_{10}^4 = 10 \\times 9 \\times 8 \\times 7 = 5{,}040$.
> **Conclusion:** only 50.4% of the PINs remain. If someone knows this habit of yours, they have almost half as many PINs to try.

> [!EXAMPLE] Example 2: Forming a team of 5
> A department has 7 women and 5 men. You need 5 people.
> **Exactly 3 women and 2 men:** two steps, so multiply: $C_7^3 \\cdot C_5^2 = 35 \\times 10 = 350$ ways.
> **At least 1 man:** take all cases minus the all-women case: $C_{12}^5 - C_7^5 = 792 - 21 = 771$ ways.`,t=`> Lesson question: **is "it is not true that both machines are broken" the same as "both machines work"?**

After this lesson, you can turn an everyday sentence into event notation and tell mutually exclusive events from complementary ones *(CLO1, CLO2)*.

## 1. Random experiments and events

- **Random experiment** (trial): something you can repeat under the same conditions. You know all possible results in advance, but not which one will happen this time.
- **Sample space** $\\Omega$: the set of all possible results. For one die, $\\Omega = \\{1; 2; 3; 4; 5; 6\\}$.
- **Event:** a subset of $\\Omega$. "An even number" is $A = \\{2; 4; 6\\}$. The event happens when the result of the experiment is in that set.
- The **certain event** is $\\Omega$ and the **impossible event** is $\\varnothing$.

## 2. Relations and operations

| Notation | Read as | Happens when |
| :--- | :--- | :--- |
| $A \\subset B$ | $A$ implies $B$ | whenever $A$ happens, $B$ happens |
| $A \\cup B$ or $A + B$ | union (sum) | **at least one** of the two happens |
| $A \\cap B$ or $AB$ | intersection (product) | **both** happen |
| $A \\setminus B$ | difference | $A$ happens and $B$ does not |
| $\\overline{A}$ | complement of $A$ | $A$ does not happen |

**Mutually exclusive** means two events cannot happen together: $AB = \\varnothing$. **Complementary** is stronger: they cannot happen together **and** one of them must happen. All complementary pairs are mutually exclusive, but not the other way round. With a die, "a 1" and "a 2" are mutually exclusive but not complementary, because you can get a 5.

A group of events $B_1, B_2, \\ldots, B_n$ is a **complete system** (a partition) if they are mutually exclusive in pairs and together make up $\\Omega$. You will need this for the law of total probability in Lesson 1.5.

## 3. De Morgan's laws

$$\\overline{A \\cup B} = \\overline{A} \\cap \\overline{B} \\qquad \\overline{A \\cap B} = \\overline{A} \\cup \\overline{B}$$

In words: the opposite of "at least one" is "none". The opposite of "both" is "at least one is not".

> [!EXAMPLE] Example 3: From sentences to notation
> A clinic has two test machines. Let $A$ be "machine 1 is broken" and $B$ be "machine 2 is broken".
> **Both broken:** $AB$.
> **At least one broken:** $A \\cup B$.
> **Both work:** $\\overline{A} \\cap \\overline{B} = \\overline{A \\cup B}$.
> **Only one is broken:** $A\\overline{B} \\cup \\overline{A}B$.
> **Not both broken:** $\\overline{AB} = \\overline{A} \\cup \\overline{B}$, meaning **at least one machine works**. So the two sentences in the lesson question are not the same.`,n=`> Lesson question: **a baby is either a boy or a girl, only two possibilities. So is the probability of a boy exactly 1/2?**

After this lesson, you can find a probability with two definitions and explain why "two possibilities" is not enough to say 50% *(CLO1, CLO2, CLO5)*.

## 1. The equally likely definition

If an experiment has $n$ **equally likely** results and $m$ of them make $A$ happen (favorable results), then

$$P(A) = \\frac{m}{n}$$

It follows that $0 \\le P(A) \\le 1$, $P(\\Omega) = 1$ and $P(\\varnothing) = 0$.

There are three steps: (1) decide what one result is, (2) count $n$, (3) count $m$ **in the same way** as $n$. If you count $n$ with order, count $m$ with order too.


> [!EXAMPLE] Example 4: Taking 2 boxes from a batch of 10
> The batch has 10 boxes and 3 are dented. Take 2 at random at the same time.
> **Total results:** $n = C_{10}^2 = 45$.
> **Exactly 1 dented:** $m = C_3^1 \\cdot C_7^1 = 21$, $P = 21/45 \\approx 0.467$.
> **At least 1 dented:** use the complement "none is dented": $P = 1 - C_7^2/C_{10}^2 = 1 - 21/45 \\approx 0.533$.

In a draw of 6 numbers from 45, one ticket has exactly 1 favorable result out of $C_{45}^6 = 8{,}145{,}060$. The chance of matching all 6 is about 1 in 8.1 million. The numbers 1, 2, 3, 4, 5, 6 have **the same** chance as numbers that look more "random".

## 2. The statistical definition

When the results are **not** equally likely, repeat the experiment many times and count. If $A$ happens $m$ times in $n$ trials, its **relative frequency** is $f_n(A) = m/n$. As $n$ grows, the frequency moves in a smaller and smaller range around a fixed number. That number is the probability of $A$. For large $n$, take $P(A) \\approx m/n$.

| | Equally likely | Statistical |
| :--- | :--- | :--- |
| Needs | An argument about symmetry | Data from many observations |
| Good for | Dice, cards, lots, random choice | Disease, accidents, machine faults, buying behavior |
| Weakness | Wrong if the results are not equally likely | Only approximate, and depends on the conditions |

**Answer to the lesson question:** "only two possibilities" does not mean "two equal possibilities". According to the National Statistics Office, in 2025 Vietnam had 110.1 boys born for every 100 girls. So $P(\\text{boy}) \\approx 110.1/210.1 \\approx 0.524$.`,a="Choosing $k$ of $n$ items when order does not matter and nothing repeats",o="The link between arrangements and combinations",s='"None": $\\overline{A \\cup B} = \\overline{A} \\cap \\overline{B}$',i="Conditional probability $P(A \\mid B)$",r="How to check that $A$ and $B$ are independent",h="Bernoulli's formula",l="$A$ happening does not affect $B$",d="Which formula counts the ways to choose $k$ of $n$ items, without order and without repeats?",$="This is the combination $C_n^k$. Without dividing by $k!$ it is an arrangement, where order counts.",c="From 10 students, choose 3 for three different roles: leader, secretary and treasurer. How many ways are there?",u="The roles differ, so order counts: $A_{10}^3 = 10 \\times 9 \\times 8 = 720$.",p="Neither patient recovered",m="By De Morgan, $\\overline{AB} = \\overline{A} \\cup \\overline{B}$.",f="0.35",y="Because the two possibilities may not be equally likely",b="0.995",g="1.85",v="Supplier X delivers 60% of the parts with a 2% defect rate. Supplier Y delivers 40% with a 5% defect rate. One part is defective. What is the chance it came from Y?",w="62.5%",x="$P(\\text{defect}) = 0.6 \\times 0.02 + 0.4 \\times 0.05 = 0.032$, so the answer is $0.02/0.032 = 0.625$.",k="Each order is late with probability 0.1, independently. Out of 5 orders, the probability of exactly 1 late order is closest to which number?",Wt="0.5",q="0.41",A="0.328",T=`> Lesson question: **what is the probability that a student is **exactly** 170 cm tall, not a hair more or less?**

After this lesson, you can tell whether a variable is discrete or continuous, build a distribution table and find probabilities from a density function *(CLO1, CLO2)*.

## 1. What is a random variable?

A **random variable** is a rule that gives a number to each result of an experiment. We write it with a capital letter, $X, Y$, and its actual value with a small letter, $x, y$. For example, let $X$ be the number of emergency cases in one night. Before that night, $X$ is not known. The next morning we have a value $x$, such as 7.

| | Discrete | Continuous |
| :--- | :--- | :--- |
| Values | Can be counted: 0, 1, 2... | Fill a whole interval |
| Usually from | **Counting** | **Measuring** |
| Examples | Orders, cases of illness, right answers | Height, waiting time, drug concentration |
| Described by | Probability distribution table | Density function |

## 2. Probability distribution table (discrete)

The table has two rows: the values $x_i$ and the probabilities $p_i = P(X = x_i)$. A correct table meets two conditions: every $p_i \\ge 0$ and **the** $p_i$ **add up to 1**. Always add them up as a check.


> [!EXAMPLE] Example 1: Number of dented boxes in 2 taken
> A batch of 10 boxes has 3 dented ones. Take 2 at the same time. Let $X$ be the number of dented boxes. $X$ can be 0, 1 or 2.
> $P(X = 0) = \\frac{C_7^2}{C_{10}^2} = \\frac{21}{45} = \\frac{7}{15}$
> $P(X = 1) = \\frac{C_3^1 C_7^1}{C_{10}^2} = \\frac{21}{45} = \\frac{7}{15}$
> $P(X = 2) = \\frac{C_3^2}{C_{10}^2} = \\frac{3}{45} = \\frac{1}{15}$
> **Check:** $\\frac{7}{15} + \\frac{7}{15} + \\frac{1}{15} = 1$.

## 3. Probability density function (continuous)

A continuous variable has infinitely many values, so a table is impossible. We use a **density function** $f(x)$ with two conditions:

$$f(x) \\ge 0 \\ \\forall x, \\qquad \\int_{-\\infty}^{+\\infty} f(x)\\,dx = 1$$

Probability is the **area** under the curve: $P(a < X < b) = \\int_a^b f(x)\\,dx$. A single point has no area, so $P(X = a) = 0$ for every $a$. That answers the lesson question: the probability of being **exactly** 170 cm is 0. In practice, "170 cm tall" is a rounded value. It means the interval from 169.5 to 170.5, and that interval has a positive probability.

As a result, for a continuous variable $P(a < X < b)$ and $P(a \\le X \\le b)$ are equal. For a discrete variable they are **not**. Also note that $f(x)$ is not a probability and can be greater than 1.

> [!EXAMPLE] Example 2: Find the constant and a probability
> The time to process a file (hours) has density $f(x) = kx^2$ for $0 \\le x \\le 2$, and 0 elsewhere.
> **Find** $k$: $\\int_0^2 kx^2\\,dx = \\frac{8k}{3} = 1$, so $k = \\frac{3}{8}$.
> **Probability of more than 1 hour:** $P(X > 1) = \\int_1^2 \\frac{3}{8}x^2\\,dx = \\frac{8 - 1}{8} = 0.875$.`,_="Every $p_i \\ge 0$ and the $p_i$ add up to 1",z="What is $P(X = a)$ for a continuous variable?",C="$F(x) = P(X \\le x)$, and $P(a < X \\le b) = F(b) - F(a)$",P="The short formula for the variance",E="$a^2 Var(X)$. The constant $b$ has no effect",j="About 68.3%, 95.4% and 99.7% of values lie within 1, 2 and 3 standard deviations of the mean",X="Which quantity is a continuous random variable?",L="Measure the delivery time of 20 orders",B="Let $X \\sim N(50; 16)$. What is the standard deviation of $X$?",W="A pharmacy has 4 customers per hour on average, following a Poisson distribution. What is the probability of at least 1 customer in 30 minutes?",I="0.135",F="0.982",S="97.7%",O="A loss of 5,700 thousand dong",H="Weak points found, concrete weekly tasks, success criteria and a backup plan.",M="Events or random variables are named and the conditions of the formula are stated.",N="Care and honesty (CLO5)",V=`> Lesson question: **your calculator shows two different standard deviations,** $\\sigma_x$ **and** $s_x$**. Which one should you use?**

After this lesson, you can calculate sample statistics from a frequency table and explain why we divide by $n - 1$ *(CLO1, CLO2)*.

## 1. The formulas

| Statistic | Formula for a frequency table |
| :--- | :--- |
| Sample mean | $\\overline{x} = \\frac{1}{n}\\sum n_i x_i$ |
| Sample variance | $\\hat{s}^2 = \\frac{1}{n}\\sum n_i x_i^2 - \\overline{x}^2$ |
| **Adjusted** sample variance | $s^2 = \\frac{n}{n-1}\\,\\hat{s}^2$ |
| Adjusted sample standard deviation | $s = \\sqrt{s^2}$ |
| Sample proportion | $f = \\frac{m}{n}$ |

In a grouped table, $x_i$ is the class **midpoint**. In $f = m/n$, $m$ is the number of units with the property you are interested in.

## 2. Why divide by n - 1?

We measure the spread around $\\overline{x}$, but $\\overline{x}$ comes from the same sample, so it always fits "too well" in the middle of the data. Dividing by $n$ is therefore **too small on average** compared with $\\sigma^2$. Dividing by $n - 1$ makes up exactly what is missing: $E(S^2) = \\sigma^2$. On the calculator, $\\sigma_x$ is the root of $\\hat{s}^2$ and $s_x$ is the root of $s^2$. For **estimation and testing, use** $s_x$.


> [!EXAMPLE] Example 4: Statistics of the 50 students
> Use the table in Example 3 with $x_i$ = 2, 6, 10, 14, 18 and $n_i$ = 4, 11, 18, 12, 5.
> $\\sum n_i x_i = 8 + 66 + 180 + 168 + 90 = 512$, $\\quad \\overline{x} = 512/50 = 10.24$
> $\\sum n_i x_i^2 = 16 + 396 + 1{,}800 + 2{,}352 + 1{,}620 = 6{,}184$
> $\\hat{s}^2 = 6{,}184/50 - 10.24^2 \\approx 18.822$
> $s^2 = \\frac{50}{49} \\times 18.822 \\approx 19.207$, $\\quad s \\approx 4.383$
> **Share of students with 12 hours or more:** $f = (12 + 5)/50 = 0.34$.
> **Meaning:** about 10.2 hours a week on average, and students differ quite a lot, typically by about 4.4 hours.

## 3. Using a calculator and Excel

- **Calculator:** open one-variable statistics, **turn on the frequency column**, enter $x_i$ and $n_i$, then read $\\overline{x}$, $\\sigma_x$ and $s_x$. Before you write the answer, check that $n$ on the screen is your sample size.
- **Excel with raw data:** \`AVERAGE\` for the mean, \`VAR.S\` and \`STDEV.S\` for the adjusted variance and standard deviation. \`VAR.P\` divides by $n$.

## 4. How does the sample mean vary?

$$E(\\overline{X}) = \\mu, \\qquad Var(\\overline{X}) = \\frac{\\sigma^2}{n}, \\qquad SE = \\frac{\\sigma}{\\sqrt{n}} \\approx \\frac{s}{\\sqrt{n}}$$

Each sample gives a different $\\overline{x}$, but they vary around $\\mu$ with standard deviation $\\sigma/\\sqrt{n}$, called the **standard error**. The **central limit theorem** adds: when $n$ is large enough (usually $n \\ge 30$), $\\overline{X}$ is close to normal even if $X$ is not. In the same way, the sample proportion has $E(F) = p$ and $Var(F) = p(1-p)/n$.

For the sample above, $SE \\approx 4.383/\\sqrt{50} \\approx 0.62$ hours. To cut the standard error **in half**, to 0.31, you need **four times** as many people: 200.

> [!TIP] Vietnam perspective: a nationwide nutrition survey
> The 2019 - 2020 national nutrition survey covered 22,400 households in 25 provinces and cities. It reported an average height of 168.1 cm for 18-year-old men and 156.2 cm for women. These are **sample means** used to speak about the whole country.
> When you read a figure like this, ask three things: where the sample came from, how many units it had, and how they were chosen.
> Source: [Sai Gon Giai Phong newspaper, April 15, 2021](https://www.sggp.org.vn/sau-10-nam-chieu-cao-trung-binh-cua-nam-thanh-nien-viet-nam-tang-37-cm-post590610.html).

> [!WARNING] Common exam mistakes
> **Using** $\\sigma_x$ **instead of** $s_x$ in estimation and testing.
> **Forgetting to turn on the frequency column**, so the calculator thinks there are only 5 values. The sign: $n = 5$ and not 50.
> **Using the ends of a class** and not its midpoint.
> **Thinking a large sample has no bias.** Size reduces random error. It does not fix a wrong sampling method.

## Exercises and self-check

1. Use the sick day data in Example 2 to find $\\overline{x}$, $s^2$ and $s$.
2. A sample has $n = 25$ and $\\hat{s}^2 = 9.6$. Find $s^2$.
3. You need to survey breakfast habits in a dormitory with 5 buildings. Write a sampling plan in 5 lines.


*Answers: (1)* $\\overline{x} = 1.2$; $\\hat{s}^2 = 1.16$; $s^2 = 1.2$; $s \\approx 1.095$*. (2)* $s^2 = \\frac{25}{24} \\times 9.6 = 10$*. (3) Open question. A good plan stratifies by building and says how people are chosen at random in each one.*

---

### Further open resources
- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/1-introduction), Chapter 1 on sampling and data.`,R="A random sample is a set of random variables before the survey. An observed sample is the set of numbers you collect",Y="Stratified sampling uses every group. Cluster sampling uses only some groups",D="On a calculator, do estimation and testing use $\\sigma_x$ or $s_x$?",U="In a survey, what is the sample proportion $f$?",G="The units in the sample with the property, divided by the sample size",Z="The standard deviation $\\sigma_x$ on the calculator",K="The range",Q="$E(S^2) = \\sigma^2$. Dividing by $n$ is too small on average.",J="Convenience sampling at the canteen",ee="Stratified sampling by year of study",te="Cluster sampling with two classes",ne="Because the classes have equal width",ae="2.304",It="2.6",Ft="2.5",oe="Frequency table: $x_i$ = 3, 4, 6 with $n_i$ = 2, 5, 3. What is the sample mean?",se="A survey has $n = 36$ and $s = 12$. The manager wants the standard error to fall from 2 to 1. What sample size is needed?",ie="Change it to 19 and say nothing",re="Delete the other forms with high numbers too",he="Keep it, because collected data must never be touched",le="A week has only 168 hours, so 190 must be wrong. Every change needs a reason and a record.",de="Independent means that knowing $B$ does not change the probability of $A$. $P(AB) = 0$ describes mutually exclusive events.",$e="Which property does the distribution function $F(x) = P(X \\le x)$ have?",ce="It never decreases and stays between 0 and 1",ue="The midpoint $(a + b)/2$ stands for all values in the class.",pe="$C_6^2 \\times C_4^1 = 15 \\times 4 = 60$. These are two steps in a row, so multiply; do not add.",me="0.42",fe="0.88",ye="$1 - 0.3 \\times 0.4 = 0.88$. A result above 1 is a sign of wrong addition.",St="0.6",Ot="0.3",Ht="0.9",be="The sample variance (divided by $n$) is 7 with $n = 36$. What is the adjusted sample variance?",ge="6.81",ve="Checking whether a result makes sense finds mistakes early. A common one is forgetting to subtract $P(AB)$ in the addition rule.",we="$\\frac{0.05 \\times 0.9}{0.05 \\times 0.9 + 0.95 \\times 0.1} = \\frac{0.045}{0.14} \\approx 0.321$. When a disease is rare, most positives are false.",xe="93.3%",ke="43.3%",qe="The whole group asks 200 people at the canteen on the last day",Ae="Stratify by faculty, one member per faculty, 4 days to collect and 1 spare day",Te="Share a link and take the first 200 forms",_e="Stratifying includes every faculty in the right share. Clear roles and a spare day make the plan work.",ze=`> Lesson question: **a survey of 50 people has a margin of error of 13 percentage points. How many people do you need for 5 points?**

After this lesson, you can find the sample size, confidence level and margin of error, and plan a survey that fits your resources *(CLO1, CLO2, CLO3, CLO4)*.

## 1. Three linked quantities

The formula $\\varepsilon = z_{\\alpha/2}\\frac{s}{\\sqrt{n}}$ links three things: the **margin of error** $\\varepsilon$, the **confidence level** (through $z$) and the **sample size** $n$. If you know two, you can find the third.

| Find | For a mean | For a proportion |
| :--- | :--- | :--- |
| Sample size | $n \\ge \\left(\\frac{z_{\\alpha/2}\\, s}{\\varepsilon}\\right)^2$ | $n \\ge \\frac{z_{\\alpha/2}^2 f(1-f)}{\\varepsilon^2}$ |
| Confidence level | $z = \\frac{\\varepsilon\\sqrt{n}}{s}$, $\\ 1 - \\alpha = 2\\Phi(z) - 1$ | $z = \\varepsilon\\sqrt{\\frac{n}{f(1-f)}}$, $\\ 1 - \\alpha = 2\\Phi(z) - 1$ |
| Margin of error | $\\varepsilon = z_{\\alpha/2}\\frac{s}{\\sqrt{n}}$ | $\\varepsilon = z_{\\alpha/2}\\sqrt{\\frac{f(1-f)}{n}}$ |

**Always round a sample size up**, even if the decimal part is 0.1. Rounding down misses the required precision.

For a proportion with no earlier survey, use $f = 0.5$, because $f(1-f)$ is largest there. The result is the **safest** sample size.


> [!EXAMPLE] Example 6: Finding the sample size
> Use the 50 students as a pilot survey: $s = 4.383$, $f = 0.34$. Confidence level 95%.
> **Mean within 1 hour:** $n \\ge (1.96 \\times 4.383/1)^2 \\approx 73.8$, so $n = 74$.
> **Proportion within 5 percentage points:** $n \\ge \\frac{1.96^2 \\times 0.34 \\times 0.66}{0.05^2} \\approx 344.8$, so $n = 345$.
> **Without a pilot survey:** use $f = 0.5$, $n \\ge 384.2$, so $n = 385$. You will often see this number in research papers.

> [!EXAMPLE] Example 7: Finding the confidence level and the margin of error
> **Confidence level:** with $n = 50$, if you claim "within 1 hour", then $z = \\frac{1 \\times \\sqrt{50}}{4.383} \\approx 1.61$, so $1 - \\alpha = 2\\Phi(1.61) - 1 \\approx 89.3\\%$.
> **Margin of error:** if the budget allows 200 people at 95% confidence, $\\varepsilon \\approx 0.61$ hours for the mean and about 6.6 percentage points for the proportion.

## 2. From formula to plan

The number $n$ is only the start. A good survey plan answers four more questions:

1. **What is the response rate?** If you need 345 valid answers and only 60% of invited people reply, invite $345/0.6 = 575$ people.
2. **Who does what, and by when?** Divide the work by day, and keep one spare day.
3. **How will you check quality?** For example, two people enter the same 10% of the forms and compare.
4. **How will you protect the people who answer?** Don't record names unless you need them, and say what the data are for.

> [!WARNING] Common exam mistakes
> **Using** $z$ **with a small sample and unknown** $\\sigma$. Use $t$ with $n - 1$ degrees of freedom.
> **Forgetting to divide by** $\\sqrt{n}$, which makes the interval many times too wide.
> **Looking up the wrong tail.** 95% confidence means $\\alpha/2 = 0.025$ on each side, so $\\Phi(z) = 0.975$.
> **Rounding the sample size down.** 73.8 becomes 74, and 73.1 becomes 74 too.

## Exercises and self-check

1. The waiting times of 64 patients give $\\overline{x} = 12.4$ minutes and $s = 3$ minutes. Find the 95% confidence interval for the mean waiting time.
2. Of 400 people asked, 240 support a proposal. Find the 95% confidence interval for the share of support.
3. With the data in question 1, how many patients do you need for a margin of error of at most 0.5 minutes?

*Answers: (1)* $12.4 \\pm 0.735$*, or (11.665; 13.135). (2)* $0.6 \\pm 0.048$*, or (0.552; 0.648). (3)* $n \\ge 138.3$*, so 139.*

---

### Further open resources
- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/8-introduction), Chapter 8 on confidence intervals.`,Ce="$z$ values for 90%, 95% and 99% confidence",Pe="0.5, because it gives the largest and safest sample size",Ee="$E(S^2) = \\sigma^2$. Dividing by $n$ gives an expected value below $\\sigma^2$.",je="For 95% confidence, what is $z_{\\alpha/2}$?",Xe="1.645",Le='A report says: "The 95% confidence interval for the mean satisfaction score is (7.1; 7.9)". Which reading is right?',Be="$z$, because the population is normal",We="The sample is small and $\\sigma$ is unknown, so use $t$ with $n - 1 = 15$. $\\chi^2$ is for the variance.",Ie="A sample of 100 orders has $\\overline{x} = 80$ and $s = 10$ (thousand dong). What is the 95% confidence interval for the mean?",Fe="(60.40; 99.60)",Se="(0.180; 0.220)",Oe="(0.100; 0.300)",He="Choose about 600 people at random, divide the work by day, remind them once and track the count",Me="Invite 300 people and fill in the missing forms yourselves",Ne=`> Lesson question: **last year students studied 9 hours a week on average. This year's sample gives 10.24 hours. Is that enough to say it has changed?**

After this lesson, you can test a mean in five steps and choose correctly between $z$ and $t$ *(CLO1, CLO2, CLO4)*.

## 1. The test statistic

The idea: how many **standard errors** is the sample away from $\\mu_0$? One is normal, three is suspicious.

| Case | Test statistic | Compare with |
| :--- | :---: | :---: |
| $\\sigma$ known | $z = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{\\sigma}$ | $z$ |
| $\\sigma$ unknown, $n \\ge 30$ | $z = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{s}$ | $z$ |
| $\\sigma$ unknown, $n < 30$, $X$ normal | $t = \\frac{(\\overline{x} - \\mu_0)\\sqrt{n}}{s}$ | $t$ with $n - 1$ degrees of freedom |

For $\\alpha = 0.05$: use $z_{0.025} = 1.96$ for two sides and $z_{0.05} = 1.645$ for one side.


> [!EXAMPLE] Example 2: Large sample, two-sided
> $n = 50$, $\\overline{x} = 10.24$, $s = 4.383$. Is the mean study time **different** from 9 hours? Use $\\alpha = 0.05$.
> **Steps 1 and 2:** $H_0: \\mu = 9$; $H_1: \\mu \\ne 9$; $\\alpha = 0.05$.
> **Step 3:** $z = \\frac{(10.24 - 9)\\sqrt{50}}{4.383} \\approx 2.00$.
> **Step 4:** $2.00 > 1.96$, so reject $H_0$. The p-value is about 0.045, below 0.05.
> **Step 5:** at the 5% level, the mean study time is different from 9 hours. But the result is very close to the limit: at $\\alpha = 0.01$, $2.00 < 2.576$ and you can't reject $H_0$.

Compare it with the 95% interval in Lesson 4.2: $(9.03; \\ 11.45)$ does **not contain** 9. A two-sided test at level $\\alpha$ and a $1 - \\alpha$ confidence interval always agree: if $\\mu_0$ is outside the interval, reject $H_0$.

> [!EXAMPLE] Example 3: Small sample: does the machine fill 100 ml?
> $n = 9$, $\\overline{x} = 99.5$ ml, $s = 0.6$ ml. The volume is normal, $\\alpha = 0.05$.
> **Hypotheses:** $H_0: \\mu = 100$; $H_1: \\mu \\ne 100$.
> **Calculate:** $t = \\frac{(99.5 - 100)\\sqrt{9}}{0.6} = -2.5$.
> **Compare:** $\\lvert t \\rvert = 2.5 > t_{0.025;\\,8} = 2.306$, so reject $H_0$.
> **Conclusion:** at the 5% level, the machine does not fill 100 ml, and the sample shows it underfills. The next step is to adjust the machine and measure again, not only to write a report.

## 2. One side or two?

If the question is "does the machine **underfill**", then $H_1: \\mu < 100$ and you need only $t < -t_{0.05;\\,8} = -1.860$. The one-sided limit is easier to pass. So choosing one side **after** seeing the data is cheating: you pick the rules to fit the result.`,Ve="What is a type II error?",Re="5% critical values: one-sided and two-sided",Ye="$p_0$, because we assume $H_0$ is true",De="$H_0$ is rejected and it is false",Ue="The probability of a type I error is the significance level $\\alpha$.",Ge="When $p = 1 - \\alpha$",Ze="A small p-value means this sample is unlikely if $H_0$ is true.",Ke="Reject $H_0$ at both 5% and 1%",Qe="Reject $H_0$ at 5% but not at 1%",Je="Of 400 people, 224 (56%) like the new packaging. At the 5% level, is there enough evidence that more than half of customers like it?",et="Yes, because 56% is more than 50%, with no need to calculate",tt="No, because $z = 0.12$",nt="$t = 2.4$, not enough evidence because the sample is small",at="$t = (251.2 - 250) \\times 4/2 = 2.4$. The critical $t$ value already allows for the small sample.",ot="A group tests 20 different hypotheses on one data set, and only one has $p < 0.05$. Which report is the most proper?",st="Report only the one with $p < 0.05$ to keep it short",it="Planning and teamwork (CLO3)",rt="Correct calculation (CLO2)",ht="States sampling bias, refusals and AI help; protects the people who answered.",lt="The common part $AB$ is counted twice, so subtract it once.",dt="The expected value is $np$ and the variance is $np(1 - p)$.",$t="The sample mean",ct="$26 \\times 10^3 = 26{,}000$. The value 18,720 is for three different digits.",ut="Let $X \\sim N(100; 25)$. Find $P(X \\le 105)$, given $\\Phi(1) = 0.841$.",pt="It stays the same",mt="It moves to the right",ft="$z$ rises from 1.96 to 2.576, so the margin of error $\\varepsilon$ is larger.",yt='"Decreased" needs evidence, so it goes in $H_1$. The equal sign is in $H_0$.',bt="Remove a few values to get the wanted result",gt="Leave this part out",vt="6.33",Mt="6.8",wt="3.67%",xt="Total probability: $0.5 \\times 0.04 + 0.3 \\times 0.02 + 0.2 \\times 0.05 = 0.036$. The value 3.67% is the simple average.",kt="0.349",qt="(110.80; 189.20)",At="(148.00; 152.00)",Tt="$\\varepsilon = 1.96 \\times 20/\\sqrt{100} = 3.92$. The interval (110.80; 189.20) comes from forgetting $\\sqrt{n}$.",_t="The complaint rate used to be 8%. In a sample of 400 new orders, 48 have complaints (12%). At the 5% level, is there enough evidence that the rate has increased?",zt="No, $z \\approx 0.15 < 1.645$",Ct="No, because 4 percentage points is too small",Pt="$z = \\frac{0.12 - 0.08}{\\sqrt{0.08 \\times 0.92/400}} \\approx 2.95$. A proportion test uses $p_0$ and does not need $\\sigma$.",Et="Say nothing because the report is already in",jt="Blame the software",Xt="VNEconomics Editorial Board",Lt="Welcome to Probability and Statistics (001030)!",Bt="The course has 5 chapters over 6 weeks and follows syllabus 001030. Read the study guide, get a calculator with a statistics mode, then go to Chapter 1. You can ask questions in the Q&A section of each lesson.",Nt={"1l5xy2g5zt1":`## 1. What will this course help you do?

After the course you can **calculate how likely something is, sum up a set of data, and use a small sample to say something well founded about the whole population**. You also know when there is not enough evidence to conclude.

The course follows the syllabus **Probability and Statistics (001030)**, 2 credits, **100 hours**: 30 guided hours and 70 hours of self-study over 6 weeks. High school math is enough. A few places use simple integrals, and each has a step-by-step solution.

**Books in the syllabus:**

- Nguyen Thi Mong Ngoc, Nguyen Van Thin, Nguyen Thi Hong Nhung (2024), *Textbook of Probability and Statistics*, Vietnam National University Ho Chi Minh City Press. This is the main textbook.
- Tong Dinh Quy (2007), *Textbook of Probability and Statistics*. Further reading.
- Nguyen Phan Dung (chief editor), Quach Thi Sen, Pham Thi Hong Cam (2018, 2023), *Probability and Statistics*, Medical Publishing House. Further reading from a medical publisher.

The lessons, examples and questions here were **written by our editors** in the order of the syllabus and do not copy the books. Data marked "made up for practice" or "suppose" are invented; real data always have a source. Notation may differ from your textbook, above all for the distribution function and the Laplace table. Where they differ, follow your textbook and lecturer.

## 2. How should you study each lesson?

1. **Read the lesson question** and guess the answer before you study. A wrong guess is useful too.
2. **Watch the video.** The videos are made by outside lecturers and channels (in Vietnamese), and some notation may differ from the lesson.
3. **Cover the solution and do the example again** on paper. Understanding a solution is not the same as being able to do it.
4. **Use the flashcards** right after the lesson, then after one day and after four days.
5. **Do the exercises and the quiz.** Below 70%, read the explanations and try again.

**6-week plan:** Chapter 1 in weeks 1 and 2, Chapter 2 in week 3, the rest of Chapter 2 and Chapter 3 in week 4, Chapter 4 in week 5, Chapter 5 and review in week 6. Weeks 4 and 6 are the heaviest (20 hours).

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Continuous assessment, weeks 1 to 4, multiple choice | 20% | Chapter quizzes |
| Midterm, week 5, multiple choice | 20% | Midterm practice |
| Final, multiple choice | 60% | Final practice test; the real exam is held by the university |

Your total **on this platform** has three parts: quizzes 60%, assignments 20% and lesson completion 20%. The two assignments are extra practice and are not in the syllabus. If you take this course at the university, your lecturer decides the official grade. The syllabus requires **at least 80%** attendance and 4.0 out of 10 to pass. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four habits that prevent mistakes

- **Name it first, then calculate.** Write "Let $A$ be the event..." or "Let $X$ be the number..." before you choose a formula.
- **Check the conditions of the formula:** Are the events independent? Is the sample large enough? Is the population normal?
- **Look at the result:** a probability is between 0 and 1, a variance is not negative and an interval contains the estimate.
- **Conclude in the words** of the problem; do not stop at a number.`,"22jhz4p6s2z":"[OpenStax](https://openstax.org/details/books/introductory-statistics-2e) lets you read online and download the PDF for free. To match the course: Chapter 1 goes with chapter 3 of the book, Chapter 2 with chapters 4 and 6, Chapter 3 with chapter 1, Chapter 4 with chapter 8, Chapter 5 with chapter 9. Some notation may differ from this course.","1e5znen0j2v":`In the exam you usually get tables. This page helps you learn to use them.

## 1. Normal distribution: critical values

| Confidence level | Two-sided $z_{\\alpha/2}$ | One-sided, same $\\alpha$ $z_{\\alpha}$ |
| :---: | :---: | :---: |
| 90% | 1.645 | 1.282 |
| 95% | 1.960 | 1.645 |
| 99% | 2.576 | 2.326 |

Some values of $\\Phi(z) = P(Z \\le z)$: $\\Phi(0.5) = 0.691$; $\\Phi(1) = 0.841$; $\\Phi(1.5) = 0.933$; $\\Phi(2) = 0.977$; $\\Phi(2.5) = 0.994$. Many Vietnamese books print the Laplace table $\\varphi(z)$ with $\\Phi(z) = 0.5 + \\varphi(z)$, so check whether your table starts at 0 or 0.5.

## 2. Student's t and chi-square (degrees of freedom = n - 1)

| Degrees of freedom | $t_{0.05}$ | $t_{0.025}$ | $t_{0.005}$ | $\\chi^2_{0.975}$ | $\\chi^2_{0.025}$ |
| :---: | :---: | :---: | :---: | :---: | :---: |
| 5 | 2.015 | 2.571 | 4.032 | 0.83 | 12.83 |
| 8 | 1.860 | 2.306 | 3.355 | 2.18 | 17.53 |
| 9 | 1.833 | 2.262 | 3.250 | 2.70 | 19.02 |
| 10 | 1.812 | 2.228 | 3.169 | 3.25 | 20.48 |
| 15 | 1.753 | 2.131 | 2.947 | 6.26 | 27.49 |
| 20 | 1.725 | 2.086 | 2.845 | 9.59 | 34.17 |
| 24 | 1.711 | 2.064 | 2.797 | 12.40 | 39.36 |
| 29 | 1.699 | 2.045 | 2.756 | 16.05 | 45.72 |

The subscript is the area to the **right** of the value. For example, $n = 9$ with 95% confidence: 8 degrees of freedom, column $t_{0.025}$, gives 2.306. Our editors calculated this table with software. Full tables are on the [NIST page](https://www.itl.nist.gov/div898/handbook/eda/section3/eda367.htm).`,t19gtml3b6:e,jj3cz7n5uy:t,ursd6dfm29:n,"1viy0b7nvt4":`> Lesson question: **in a class, 60% of students know Excel and 30% know Python. Do 90% know at least one of them?**

After this lesson, you can use the addition and multiplication rules, find a conditional probability and check whether two events are independent *(CLO1, CLO2, CLO4)*.

## 1. The addition rule

$$P(A \\cup B) = P(A) + P(B) - P(AB)$$

Subtract $P(AB)$ because the shared part was counted twice. If $A$ and $B$ are mutually exclusive, $P(AB) = 0$ and only $P(A) + P(B)$ is left. This gives the complement rule, very useful when a question says "at least one": $P(\\overline{A}) = 1 - P(A)$.

In the lesson question we don't know how many can use both. If 20% know both, the answer is 60% + 30% - 20% = 70%. The figure 90% is right only if nobody knows both.

## 2. Conditional probability

The probability of $A$ **given that** $B$ has happened:

$$P(A \\mid B) = \\frac{P(AB)}{P(B)}, \\quad P(B) > 0$$

Think of it this way: once $B$ has happened, the sample space shrinks to $B$, and we ask how much of $B$ is also in $A$. With the figures above, among people who know Python the share who know Excel is $0.2/0.3 \\approx 0.667$. Among people who know Excel, the share who know Python is $0.2/0.6 \\approx 0.333$. The two are different, so **never swap** $P(A \\mid B)$ and $P(B \\mid A)$.


## 3. The multiplication rule and independence

$$P(AB) = P(B) \\cdot P(A \\mid B) = P(A) \\cdot P(B \\mid A)$$

Two events are **independent** when one happening does not change the probability of the other. The rule then becomes $P(AB) = P(A) \\cdot P(B)$. This is also the test: work out both sides and compare.

For Excel and Python: $0.6 \\times 0.3 = 0.18$, which is not 0.2. So the two skills are **not independent**. People who know one tend to know the other.

> [!EXAMPLE] Example 5: Taking one after the other without putting back
> The same batch of 10 boxes with 3 dented, as in Lesson 1.3. Take 2 boxes one after the other.
> **Both dented:** $P = \\frac{3}{10} \\cdot \\frac{2}{9} \\approx 0.067$.
> **Why 2/9 for the second?** Once a dented box is out, 9 boxes are left and 2 are dented. The two draws are **not independent**. If you put the box back first, they are independent and the result is $0.3 \\times 0.3 = 0.09$.

> [!EXAMPLE] Example 6: Two backup generators
> A hospital has two generators that work independently. Machine 1 starts with probability 0.9, machine 2 with 0.8.
> **Both start:** $0.9 \\times 0.8 = 0.72$.
> **Exactly one:** $0.9 \\times 0.2 + 0.1 \\times 0.8 = 0.26$.
> **At least one:** $1 - 0.1 \\times 0.2 = 0.98$.
> **Meaning:** adding a weaker machine still raises safety from 90% to 98%, as long as the machines are truly independent. If both use the same fuel tank, the calculation is no longer valid.`,"76b40zsdug":`> Lesson question: **a test is right for 84% of sick people and 98% of healthy people. Your result is positive. Is the chance that you are really sick 84%, 98% or something else?**

After this lesson, you can use the law of total probability, Bayes' formula and Bernoulli's formula, and explain the result to someone who has not studied statistics *(CLO1, CLO2, CLO4)*.

## 1. The law of total probability

Event $A$ can happen along several paths: through $B_1$, through $B_2$ and so on. If $B_1, \\ldots, B_n$ is a complete system, then

$$P(A) = P(B_1)P(A \\mid B_1) + P(B_2)P(A \\mid B_2) + \\cdots + P(B_n)P(A \\mid B_n)$$

Draw a tree: **multiply along each branch, then add the branches** that lead to $A$.

## 2. Bayes' formula: from result back to cause

$$P(B_k \\mid A) = \\frac{P(B_k)P(A \\mid B_k)}{P(A)}$$

The denominator is the total probability you have just found. The numerator is **one branch** of that sum. $P(B_k)$ is the probability **before** the information and $P(B_k \\mid A)$ is the probability **after** it.


> [!EXAMPLE] Example 7: The same test in two different places
> A study in Ho Chi Minh City found that a rapid dengue test using three markers (NS1, IgM, IgG) was positive for about 84% of dengue patients and negative for about 98% of people whose fever had another cause.
> **Case 1, a clinic in the epidemic season, assume 30% of visitors have dengue:** $P(+) = 0.3 \\times 0.84 + 0.7 \\times 0.02 = 0.266$, so $P(\\text{sick} \\mid +) = 0.252/0.266 \\approx 0.947$.
> **Case 2, mass testing, assume only 2% have it:** $P(+) = 0.02 \\times 0.84 + 0.98 \\times 0.02 = 0.0364$, so $P(\\text{sick} \\mid +) = 0.0168/0.0364 \\approx 0.462$.
> **Conclusion:** the same test gives about 95% certainty in one place and only 46% in another. The starting rate of the disease matters a lot. This is an illustration. A doctor makes the diagnosis.

## 3. Bernoulli's formula

Repeat a trial $n$ times **independently**. Each time there are only two results (success or failure) and the probability of success is always $p$. The probability of exactly $k$ successes is

$$P_n(k) = C_n^k \\, p^k (1-p)^{n-k}, \\quad k = 0, 1, \\ldots, n$$

Why $C_n^k$? Because the $k$ successes can fall in different places among the $n$ trials, and there are $C_n^k$ ways to choose the places.

For example, choose 5 births at random, with $p = 0.524$ for a boy as in Lesson 1.3. The probability of exactly 3 boys is $C_5^3 \\times 0.524^3 \\times 0.476^2 \\approx 0.326$. For another worked example, watch [Bernoulli's formula](https://www.youtube.com/watch?v=Mtfx8l1_r38) (in Vietnamese).

> [!TIP] Vietnam perspective: probability in population statistics
> In 2025 Vietnam's sex ratio at birth was 110.1 boys per 100 girls, down from 110.7 in 2024. The natural level is about 105 to 106.
> As probabilities, 0.524 against about 0.513 looks like a tiny gap. But over millions of births it adds up to a very large number of people. That is why the statistics office follows it every year.
> Source: [National Statistics Office, November 12, 2026](https://www.nso.gov.vn/bai-top/2026/11/thong-cao-bao-chi-bao-cao-quoc-gia-ve-dang-ky-va-thong-ke-ho-tich-nam-2025-va-bao-cao-thuc-trang-va-xu-huong-nguyen-nhan-tu-vong-tai-viet-nam-giai-doan-2021-2025/) and [UNFPA Viet Nam, 2021](https://vietnam.unfpa.org/sites/default/files/pub-pdf/20210308_srb_factsheet_vie_final_0.pdf).

> [!WARNING] Common exam mistakes
> **Mixing up arrangements and combinations.** Ask: does swapping two items change the result?
> **Treating mutually exclusive as independent.** Two mutually exclusive events with positive probabilities **cannot** be independent: if one happens, you know the other did not.
> **Reversing the condition.** 84% is $P(+ \\mid \\text{sick})$, not $P(\\text{sick} \\mid +)$.
> **Using Bernoulli when drawing without replacement.** Then $p$ changes each time, so use combinations.

## Exercises and self-check

1. There are 8 teams. In how many ways can first, second and third prizes be given? In how many ways can 3 teams be chosen for the next round?
2. Three workshops make 50%, 30% and 20% of the products, with defect rates of 1%, 2% and 3%. What is the probability that a random product is defective? If it is defective, what is the chance it came from workshop 3?
3. A test has 10 questions with 4 options each. You guess every answer. What is the probability of getting 5 or more right?


*Answers: (1)* $A_8^3 = 336$ *and* $C_8^3 = 56$*. (2) 0.017 and* $0.006/0.017 \\approx 0.353$*. (3) about 0.078.*

---

### Further open resources
- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/3-introduction), Chapter 3 on probability.
- [Tricou et al., BMC Infectious Diseases, 2010](https://www.ncbi.nlm.nih.gov/pmc/articles/PMC2895602/): the source of the dengue test data in Example 7.`,"1d3jnaqrd5c":"When do you use a combination $C_n^k$?",x5jw1ih2lz:a,ygorcfptqa:o,"26wbm2jvm5q":"How do mutually exclusive and complementary events differ?","11f16v33mv6":"In both, the events cannot happen together. With complementary events, one of them must happen","1octjsadul3":'The opposite of "at least one"',h7k1ndph1h:s,"1b96x4qiyxu":"The general addition rule",uydtmd0arm:i,zx5mpnmqzg:r,"794qnm0ok1":"Compare $P(AB)$ with $P(A) \\cdot P(B)$","26836v2s7ki":"When do you use Bayes' formula?","18q5rkhz12h":"When you know the result and want the probability of a cause",qrki1zdn35:h,"1a1he9iff0c":"When are two events $A$ and $B$ mutually exclusive?","1qm96anvmn9":"One of them must happen","23u5as0bymo":"They cannot happen together",fqgkyzb481:l,"1j0rn362p6l":"Mutually exclusive means $AB = \\varnothing$. Not affecting each other is independence, a different idea.",e6et40o8v:d,jtlc3pzgbd:$,"1nd5y2g9pmt":"Which formula is always true for any events $A$ and $B$?","27k3kubf5x6":"$P(A) + P(B)$ holds only for mutually exclusive events, and $P(A) \\cdot P(B)$ only for independent ones.",ktrtvdlq1f:c,"22pt8e58am2":"1,000",k3nx07jssl:u,"1slqhighg3h":'What is the opposite of "both patients recovered"?',e8zbd2lcn1:p,"1cejoovndxy":"Exactly one patient recovered","1ufnqqwnyxf":"At least one patient recovered","19x2w0cmrxk":"At least one patient did not recover",hjm7hzzvqk:m,"1sydr49n2b1":"Given $P(A) = 0.7$, $P(B) = 0.5$ and $P(AB) = 0.4$, find $P(A \\mid B)$.",fqowwt5qoj:f,"28xht2bpqis":"0.571","14ahoosadky":"0.8","72bhc6z180":"0.7","2g0ewckcmys":"$P(A \\mid B) = 0.4/0.5 = 0.8$. Dividing by 0.7 gives $P(B \\mid A)$.","1ydl5tpsz73":`Why can't we say "tomorrow it will either rain or not, so the chance of rain is 50%"?`,zs9thzjtgg:y,"1bf2fmdcj0a":"Because rain is not an event","1hw75lil0wr":"Because the chance of rain is always above 50%","26jdvcbsdol":"Because the two events are not complementary","1x5a8dglsew":"The formula $m/n$ works only when the results are equally likely. Here you need observed data.","1l4003bbuoi":"A fire alarm has two independent sensors that detect smoke with probabilities 0.95 and 0.9. What is the probability that at least one detects it?","1mh0l5rh7hi":"0.855",xp7ytgrrm6:b,"1zxx8xlqpxb":"0.925",jyi8cbzpkg:g,"1tn7d400fix":"Use the complement: $1 - 0.05 \\times 0.1 = 0.995$. The figure 0.855 is the probability that both detect it.",fkp0690gpn:v,mgth31tfmo:w,b1jwpyvxrr:x,kvb9yw2sv1:k,"25hfyzrx3bd":"0.1",qklizygfke:"0.5",h8c9f4hf3:q,rjgqkhp5ss:A,"2day9lvkrq":"$C_5^1 \\times 0.1 \\times 0.9^4 \\approx 0.328$. The figure 0.41 is the probability of at least 1 late order.",h1nku9p2rj:T,"1q17a70h10v":`> Lesson question: **a shop promises delivery within 45 minutes. Which number tells you whether it can keep the promise?**

After this lesson, you can write the distribution function of a random variable and use it to find the probability of an interval *(CLO1, CLO2)*.

## 1. Definition

$$F(x) = P(X \\le x), \\quad x \\in \\mathbb{R}$$

$F(x)$ collects all the probability to the left of $x$, including $x$ itself. The promise "within 45 minutes" is exactly $F(45)$. If $F(45) = 0.92$, about 92 of every 100 orders arrive on time.

> [!NOTE] A note on different books
> Some Vietnamese textbooks define $F(x) = P(X < x)$. For continuous variables both give the same result. For discrete variables they differ exactly at the jump points. Check which one your textbook uses and stay consistent in the exam.

## 2. Four properties

1. $0 \\le F(x) \\le 1$.
2. $F$ **never goes down**: if $a < b$, then $F(a) \\le F(b)$.
3. $F(-\\infty) = 0$, $F(+\\infty) = 1$.
4. $P(a < X \\le b) = F(b) - F(a)$, and $P(X > a) = 1 - F(a)$.

The fourth property is why we need $F$: once you have it, the probability of any interval is just a subtraction.

## 3. The discrete case: a staircase

Add the probabilities from left to right. For the dented boxes in Example 1:

| Range of $x$ | $F(x)$ |
| :--- | :--- |
| $x < 0$ | 0 |
| $0 \\le x < 1$ | $7/15$ |
| $1 \\le x < 2$ | $14/15$ |
| $x \\ge 2$ | 1 |

The graph jumps at each possible value of $X$, and the **height of the jump** is the probability at that point. At $x = 1$ the jump is $14/15 - 7/15 = 7/15$.

## 4. The continuous case: integral and derivative

$$F(x) = \\int_{-\\infty}^{x} f(t)\\,dt, \\qquad f(x) = F'(x)$$


> [!EXAMPLE] Example 3: From density to distribution function
> Continue Example 2 with $f(x) = \\frac{3}{8}x^2$ on $[0; 2]$.
> **The three parts of** $F$: $F(x) = 0$ for $x < 0$; $F(x) = \\frac{x^3}{8}$ for $0 \\le x \\le 2$; $F(x) = 1$ for $x > 2$.
> **From 0.5 to 1.5 hours:** $F(1.5) - F(0.5) = \\frac{3.375 - 0.125}{8} \\approx 0.406$.
> **More than 1.5 hours:** $1 - F(1.5) \\approx 0.578$.
> **Check:** the derivative $\\left(\\frac{x^3}{8}\\right)' = \\frac{3}{8}x^2$ is the original $f(x)$.`,"25wwlts94ay":`> Lesson question: **a lottery ticket costs 10,000 dong, and 1 in 1,000 tickets wins 5 million dong. If you buy very many tickets, how much do you gain or lose per ticket on average?**

After this lesson, you can calculate and explain the expected value, variance, standard deviation, mode and median of a random variable *(CLO1, CLO2, CLO4)*.

## 1. Expected value: the long-run average

$$E(X) = \\sum_i x_i p_i \\quad \\text{discrete} \\qquad E(X) = \\int_{-\\infty}^{+\\infty} x f(x)\\,dx \\quad \\text{continuous}$$

The expected value is a weighted average, and the weights are the probabilities. It is **not necessarily** a value that $X$ can take. For the ticket above, the average prize is $5{,}000{,}000 \\times 0.001 = 5{,}000$ dong. After the ticket price of 10,000 dong, you **lose 5,000 dong per ticket on average**.

Useful properties: $E(aX + b) = aE(X) + b$ and $E(X + Y) = E(X) + E(Y)$ for **any** $X, Y$.

## 2. Variance and standard deviation: how much it varies

$$Var(X) = E\\left[(X - E(X))^2\\right] = E(X^2) - [E(X)]^2, \\qquad \\sigma(X) = \\sqrt{Var(X)}$$

Many textbooks write the variance as $D(X)$. Its unit is squared and hard to picture, so when we explain a result we use the **standard deviation**, which has the same unit as $X$. Properties: $Var(aX + b) = a^2 Var(X)$, because adding a constant $b$ does not spread the data. $Var(X + Y) = Var(X) + Var(Y)$ when $X, Y$ are **independent**.

## 3. Mode and median

- **Mode** $Mod(X)$: the value with the highest probability (discrete), or the point where $f(x)$ is largest (continuous).
- **Median** $Med(X)$: the point $m$ that splits the probability in half: $P(X \\le m) \\ge 0.5$ and $P(X \\ge m) \\ge 0.5$. For a continuous variable, solve $F(m) = 0.5$.

When a distribution is skewed, like income or waiting time, the median describes "the person in the middle" better than the expected value.


> [!EXAMPLE] Example 4: Discrete: the number of dented boxes
> Use the table in Example 1: $P(0) = P(1) = 7/15$, $P(2) = 1/15$.
> $E(X) = 0 \\cdot \\frac{7}{15} + 1 \\cdot \\frac{7}{15} + 2 \\cdot \\frac{1}{15} = 0.6$
> $E(X^2) = 0 + \\frac{7}{15} + \\frac{4}{15} \\approx 0.733$
> $Var(X) \\approx 0.733 - 0.6^2 = 0.373$, $\\sigma(X) \\approx 0.611$
> **Mod:** 0 and 1, because they share the highest probability. **Median:** 1.

> [!EXAMPLE] Example 5: Continuous: file processing time
> With $f(x) = \\frac{3}{8}x^2$ on $[0; 2]$:
> $E(X) = \\int_0^2 \\frac{3}{8}x^3\\,dx = 1.5$, $\\quad E(X^2) = \\int_0^2 \\frac{3}{8}x^4\\,dx = 2.4$
> $Var(X) = 2.4 - 1.5^2 = 0.15$, $\\quad \\sigma(X) \\approx 0.387$
> **Median:** $\\frac{m^3}{8} = 0.5$, so $m = \\sqrt[3]{4} \\approx 1.587$. The **mode** is 2, where the density is highest.
> **Meaning:** a file takes 1.5 hours on average, and usually differs from that by about 0.4 hours.`,"25vo1a1m9ol":`> Lesson question: **"patients who recover out of 10" and "calls received in 1 hour" are both counts. Why do we need two different distributions?**

After this lesson, you can recognize a binomial or a Poisson problem, find probabilities and read the expected value *(CLO1, CLO2, CLO4)*.

## 1. The binomial distribution $B(n; p)$

Use it when four signs are all present: a fixed number $n$ of trials, **independent** trials, only two results per trial, and a constant probability of success $p$. $X$ is the number of successes. The formula is Bernoulli's formula from Lesson 1.5:

$$P(X = k) = C_n^k p^k (1-p)^{n-k}, \\qquad E(X) = np, \\qquad Var(X) = np(1-p)$$

**The most likely value** (mode) is the whole number $k_0$ with $np + p - 1 \\le k_0 \\le np + p$.


> [!EXAMPLE] Example 6: How well a treatment works
> A treatment cures 80% of patients. Ten people are treated independently. $X \\sim B(10; 0.8)$.
> **Exactly 8 recover:** $C_{10}^8 \\times 0.8^8 \\times 0.2^2 \\approx 0.302$.
> **At least 8 recover:** $P(8) + P(9) + P(10) \\approx 0.302 + 0.268 + 0.107 \\approx 0.678$.
> **Mean and standard deviation:** $E(X) = 8$, $\\sigma(X) = \\sqrt{1.6} \\approx 1.26$.
> **Mode:** $7.8 \\le k_0 \\le 8.8$, so $k_0 = 8$.
> **Note:** even with an 80% cure rate, exactly 8 recoveries happen only about 30% of the time.

## 2. The Poisson distribution $P(\\lambda)$

Use it to count how many times something happens in **a stretch of time or space**, when the events are independent and come at a steady average rate $\\lambda$. There is no "number of trials" $n$ here, and that answers the lesson question.

$$P(X = k) = \\frac{e^{-\\lambda} \\lambda^k}{k!}, \\quad k = 0, 1, 2, \\ldots \\qquad E(X) = Var(X) = \\lambda$$

**Change the interval, change** $\\lambda$. If there are 3 calls per hour on average, then $\\lambda = 6$ for 2 hours and $\\lambda = 1$ for 20 minutes.


> [!EXAMPLE] Example 7: A call center and a production line
> **A call center** gets 3 calls per hour on average.
> **No calls in 1 hour:** $e^{-3} \\approx 0.050$.
> **At least 2 calls:** $1 - e^{-3} - 3e^{-3} \\approx 0.801$.
> **A production line** makes 1,000 products with a defect rate of 0.002. Strictly this is $B(1{,}000; 0.002)$, but $n$ is large and $p$ is small, so we approximate with Poisson, $\\lambda = np = 2$.
> **No defects:** $e^{-2} \\approx 0.1353$, very close to the exact value $0.998^{1000} \\approx 0.1351$.

For more practice, watch [Poisson exercises](https://www.youtube.com/watch?v=SEqAlUIzpqk) (in Vietnamese).`,"3uvqqlqz69":`> Lesson question: **18-year-old men in Vietnam are 168.1 cm tall on average. About what percentage are taller than 175 cm?**

After this lesson, you can standardize a normal variable, find the probability of an interval and work back from a probability to a value *(CLO1, CLO2, CLO4)*.

## 1. The normal distribution $N(\\mu; \\sigma^2)$

$$f(x) = \\frac{1}{\\sigma\\sqrt{2\\pi}} \\, e^{-\\frac{(x-\\mu)^2}{2\\sigma^2}}$$

The curve is symmetric about $\\mu$, so the mean, median and mode are the same. $\\mu$ sets the **position** and $\\sigma$ sets the **width**: the larger $\\sigma$ is, the lower and wider the bell. Height, measurement error and many quantities made of a lot of small effects are often close to this distribution.

## 2. Standardizing

$$Z = \\frac{X - \\mu}{\\sigma} \\sim N(0; 1), \\qquad P(X \\le x) = \\Phi\\left(\\frac{x - \\mu}{\\sigma}\\right)$$

$Z$ tells you **how many standard deviations** $x$ is from the mean. So one table works for every normal distribution. By symmetry, $\\Phi(-z) = 1 - \\Phi(z)$.

> [!NOTE] Two kinds of tables
> This course uses $\\Phi(z) = P(Z \\le z)$, the same as \`NORM.S.DIST(z,TRUE)\` in Excel. Many Vietnamese books use the **Laplace function** $\\varphi(z) = P(0 \\le Z \\le z)$. The link is $\\Phi(z) = 0.5 + \\varphi(z)$ for $z \\ge 0$. Before you look something up, check the row $z = 0$: a table that gives 0.5 is a $\\Phi$ table, and one that gives 0 is a Laplace table.


> [!EXAMPLE] Example 8: Heights of young men
> The 2019 - 2020 national nutrition survey gives $\\mu = 168.1$ cm. Assume $\\sigma = 6$ cm (the summary does not give this figure) and a normal distribution.
> **Taller than 175 cm:** $z = \\frac{175 - 168.1}{6} = 1.15$, so $P = 1 - 0.8749 \\approx 12.5\\%$.
> **From 160 to 175 cm:** $\\Phi(1.15) - \\Phi(-1.35) = 0.8749 - 0.0885 \\approx 0.786$.
> **Where do the tallest 10% start?** Find $z$ with $\\Phi(z) = 0.9$. This gives $z \\approx 1.28$, so $x = 168.1 + 1.28 \\times 6 \\approx 175.8$ cm.

## 3. The three-sigma rule

For every normal distribution, about **68.3%** of values lie within $\\mu \\pm \\sigma$, about **95.4%** within $\\mu \\pm 2\\sigma$ and about **99.7%** within $\\mu \\pm 3\\sigma$. A value outside three sigma is very rare, so factories use this limit as a warning that a machine is off.

## 4. Approximating the binomial by the normal

When $np \\ge 5$ and $n(1-p) \\ge 5$, $B(n; p) \\approx N(np; np(1-p))$. Because we move from counting to measuring, we widen the limit by 0.5 (the continuity correction). For example, $X \\sim B(100; 0.2)$ has $\\mu = 20$ and $\\sigma = 4$. Then $P(X \\le 15) \\approx \\Phi\\left(\\frac{15.5 - 20}{4}\\right) \\approx \\Phi(-1.13) \\approx 0.129$, which matches the exact value 0.129. This is the basis for estimating and testing proportions in Chapters 4 and 5.


> [!TIP] Vietnam perspective: road accidents and the Poisson distribution
> In the first 11 months of 2026 the country had 43 road accidents per day on average, about 1.8 per hour. With a Poisson model and $\\lambda = 1.8$, the probability of an hour with no accident is $e^{-1.8} \\approx 0.165$, and the probability of 4 or more is about 0.109.
> **What to question:** accidents do not come at an even rate through the day. Rush hour and night differ, so one $\\lambda$ for every hour is only approximate.
> Source: [National Statistics Office, 11-month report 2026](https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/).

> [!WARNING] Common exam mistakes
> **Forgetting to check that the total is 1** when you build a table or find the constant $k$.
> **Mixing up** $E(X^2)$ **and** $[E(X)]^2$. The variance is the difference between them and is never negative.
> **Forgetting to change** $\\lambda$ when the question moves from 1 hour to 30 minutes.
> **Reading** $N(50; 16)$ **as** $\\sigma = 16$. The second number is the variance, so $\\sigma = 4$.

## Exercises and self-check

1. $X$ takes the values 1, 2, 3 with probabilities 0.2, 0.5 and $a$. Find $a$, $E(X)$ and $Var(X)$.
2. A website gets 4 sign-ups per minute on average. What is the probability of exactly 2 sign-ups in one minute?
3. Exam scores follow $X \\sim N(6; 1)$. What share of students get 7.5 or more? What share get between 5 and 7.5?


*Answers: (1)* $a = 0.3$, $E(X) = 2.1$, $Var(X) = 4.9 - 4.41 = 0.49$*. (2) about 0.147. (3) about 0.0668 and 0.7745.*

---

### Further open resources
- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/4-introduction), Chapter 4 on discrete variables, and [Chapter 6 on the normal distribution](https://openstax.org/books/introductory-statistics-2e/pages/6-introduction).
- [Seeing Theory, Brown University](https://seeing-theory.brown.edu/): animations of random variables and distributions.`,"14qfy92j28o":"Two conditions for a probability distribution table",m4woj2dqlo:_,dowy9n8vfa:z,"1ba0l4ihb84":"Zero, because a single point has no area","1z8zgi3uub5":"The distribution function $F(x)$",urehbm9paa:C,v5w34wvtiv:P,"11yckxaj9dl":"What is $Var(aX + b)$?",cylikhzruc:E,"1erou776njc":"Four signs of a binomial distribution","1vcaa7to2hk":"Fixed $n$, independent, two results, constant $p$","1la3ulg6p0h":"Expected value and variance of $P(\\lambda)$","229w224jouu":"Both equal $\\lambda$","2fyvk6ewrqw":"The standardizing formula","1lypceo0wlw":"The three-sigma rule",do8717hhhz:j,aea0w465le:X,"14hfr5mti5k":"Waiting time to see the doctor","1vptaki3fsl":"Patients who visit in one day","1ecgz40msal":"Spelling mistakes on one page","1j09mnt5t9p":"Tails in 10 coin tosses","1eow34k7ek0":"Time is measured and can take any value in an interval. The other three are counts.","1b4fliy5oen":"Which condition must a density function $f(x)$ meet?","2d8p58vzi97":"$f(x) \\le 1$ for all $x$","171vz6o4jcw":"$f(x) \\ge 0$ and the area under the curve is 1","10595rlw0vj":"$f(x)$ always goes up","17m2c52hrd7":"A density can be above 1 in places as long as the total area is 1. The function that never goes down is the distribution function $F(x)$.","202gzn91x5":"If $X$ has a Poisson distribution with parameter $\\lambda$, what is its variance?","9ahncvlg7b":"In a Poisson distribution both the mean and the variance are $\\lambda$. The square root of $\\lambda$ is the standard deviation.","1081z8r0kp1":"$X$ takes the values 0, 1, 2 with probabilities 0.5, 0.3, 0.2. Find $E(X)$.","1au2eqxflt8":"0.61","18rwh7emqrt":"1.1","1q04sr90mt1":"$0 \\times 0.5 + 1 \\times 0.3 + 2 \\times 0.2 = 0.7$. The answer 1 is the plain average of the three values, without weights.","158l3a732x8":"Given $Var(X) = 4$, find $Var(3X + 5)$.","1zo8nqoa3a1":"$Var(aX + b) = a^2 Var(X) = 9 \\times 4 = 36$. The constant 5 does not change the variance.","21l3lp7exrk":"Which case fits a binomial distribution?","1e89vsx64jh":"Ask 20 independently chosen customers and count the satisfied ones, each satisfied with probability 0.7","103jwe3jq7n":"Take 5 boxes without putting back from a batch of 12 and count the bad ones","28tghe3fljf":"Count the cars crossing a bridge in one hour",pjq0uy6z6k:L,"23acfc00ru":"It has fixed $n$, independence, two results and constant $p$. Drawing without replacement from a small batch changes $p$.",h5p3oqlguc:B,"25km4c3lmsg":"The second parameter is the variance $\\sigma^2 = 16$, so $\\sigma = 4$.",ehh4fwc964:W,nsprd2dchl:I,b23srqgmvd:F,"1zd6zxx3ayl":"0.865","11at23f9qha":"0.271","10p0o10skzq":"For 30 minutes, $\\lambda = 2$. The answer is $1 - e^{-2} \\approx 0.865$. You get 0.982 if you forget to change $\\lambda$.","10ahbhzd2p2":"Package weight follows $N(50; 16)$ (kg). About what share weigh more than 58 kg?","2b3s4mm20yl":"2.3%","1oz5nc66id7":"15.9%","1asz6cj1l9l":"30.9%",raii7k2kuz:S,"295um5qirti":"$z = (58 - 50)/4 = 2$ and $1 - \\Phi(2) \\approx 0.0228$. Dividing by 16 by mistake gives 30.9%.","1s5it3jm014":"A warranty costs 300 thousand dong. During the period, 8% of machines need a small repair (2,000 thousand dong) and 2% a big repair (4,000 thousand dong). What is the company's average profit per warranty?",ewoydovkro:O,"1l9qmd3sayi":"A profit of 60 thousand dong","6cs4c5tvyh":"A profit of 300 thousand dong","1j50nhzj1q6":"A profit of 240 thousand dong","23jsvq6vdbf":"The average cost is $0.08 \\times 2{,}000 + 0.02 \\times 4{,}000 = 240$, so the profit is $300 - 240 = 60$ thousand dong.","25qrtsa9x16":`> **AI use level: AI-0 (no AI).** This assignment trains your hand and your thinking under exam conditions. You may use a calculator, tables and books. Do not use AI to solve, suggest or check answers.

## Requirements

Work on your own in weeks 3 to 4, before the midterm. There are two parts *(CLO1, CLO2, CLO3, CLO5)*.

### Part A. Study plan (1 page)

1. **Find your weak points:** take the Chapter 1 and Chapter 2 quizzes again. Write your score and three types of problem you often get wrong.
2. **Plan to the end of the course:** for each week write your study hours, concrete tasks and how you will know you succeeded. For example: "8 Bayes problems, at least 6 correct".
3. **Backup plan:** if you lose 3 study hours in a week, how will you make up for them?

### Part B. Six problems

For each problem write four lines: **data**, **formula and why you chose it**, **calculation**, **conclusion in words**.

1. There are 7 pharmacists and 5 nurses. Choose 4 people for a trip, with exactly 2 pharmacists. How many ways are there?
2. A batch has 12 boxes of medicine, 3 of them expired. Take 2 boxes at random. Find the probability that at least one is expired.
3. A disease affects 4% of people. A test has 95% sensitivity and 92% specificity. Find the probability that a person who tests positive has the disease.
4. $X$ takes the values 0, 1, 2, 3 with probabilities 0.2; 0.4; $a$; 0.1. Find $a$, then $E(X)$ and $Var(X)$.
5. A call center gets 3 calls a minute on average, following a Poisson distribution. Find the probability of at most 2 calls in one minute.
6. Write your own problem on the normal distribution from your field, then solve it. Say which numbers are assumed.

**Before you hand it in, check:** every probability is between 0 and 1; each distribution adds up to 1; results are rounded to 3 decimal places.

**About grading:** in the syllabus, the official grade comes only from multiple-choice tests. Our editors added this assignment to train CLO3 and CLO5. If you study at the university, follow your lecturer.`,"1tduz3dxek9":"Study plan (CLO3)",qsiontz2o1:H,"197piha0e53":"Right formula with a reason (CLO1)",j3gdeym9ch:M,"13b3fltrmhy":"Calculation and explanation (CLO2)","70nvd6rt1y":"Correct results, sensible rounding and a conclusion in words for each problem.",ntgi2h22d6:N,"21osfc1ee4y":"Clear work, results checked, no AI, on time.","2chzynbj6x4":`> Lesson question: **you want to know how many hours a week students at your university study on their own. Can you stand at the library door and ask 50 people?**

After this lesson, you can identify the population, the sample and the survey unit, and plan a sample that is not biased *(CLO1, CLO3, CLO5)*.

## 1. Population and sample

The **population** is everything you want to study, with $N$ units. A **sample** is $n$ units taken from it for the survey. We use samples because studying everyone costs too much or takes too long, or because the test destroys the product, like testing how long a light bulb lasts.

| Characteristic | Population (fixed, usually unknown) | Sample (can be calculated, changes with the sample) |
| :--- | :---: | :---: |
| Mean | $\\mu$ | $\\overline{x}$ |
| Variance | $\\sigma^2$ | $s^2$ |
| Proportion | $p$ | $f$ |

## 2. Random sample and observed sample

**Before** the survey, the value of person $i$ is unknown, so it is a random variable $X_i$. A **random sample** of size $n$ is $(X_1, X_2, \\ldots, X_n)$: the variables are **independent** and have **the same distribution** as $X$. **After** the survey we have the numbers $(x_1, x_2, \\ldots, x_n)$, the **observed sample**.

Why does this matter? Because $\\overline{X}$ (capital) is a random variable with an expected value and a variance, while $\\overline{x}$ (small letter) is just one number. All of Chapters 4 and 5 rest on the distribution of $\\overline{X}$.

## 3. Sampling methods

| Method | How it works | Good when |
| :--- | :--- | :--- |
| Simple random | Number everyone, then draw lots or let a computer pick | You have a full list and the population is fairly even |
| Systematic | Choose a random start, then take every $k$-th person, $k = N/n$ | The list is long and has no cycle |
| Stratified | Split into groups that are alike inside, then sample from **every** group | Groups clearly differ, like years of study |
| Cluster | Split into clusters, choose **some** clusters and survey inside them | Units are spread out and travel is costly |

**Convenience sampling** (asking whoever you meet) is fast but often biased, and the formulas in Chapters 4 and 5 are not guaranteed for it. The lesson question is an example: people at the library usually study more than average, so the mean will be too high. Asking 500 people in the same place does **not** remove the bias.


> [!EXAMPLE] Example 1: Planning a stratified sample
> A university has 10,000 students: 4,000 in year one, 3,000 in year two, 2,000 in year three and 1,000 in year four. You need a proportional sample of $n = 200$.
> **Sampling rate:** $200/10{,}000 = 2\\%$.
> **People per group:** 80, 60, 40 and 20, a total of 200.
> **Write in your plan:** who gets the list, which tool picks the numbers, how many times to call back people you can't reach, and the finish date.`,"2di0m44xhrb":`> Lesson question: **you have 50 figures for study time, and almost none are the same. How can you see the shape of the data at a glance?**

After this lesson, you can build a frequency table, a relative frequency table and a grouped table, and choose the right chart *(CLO1, CLO2, CLO5)*.

## 1. The empirical frequency table

When a variable has **few different values**, list each value $x_i$ and count how often it appears, $n_i$ (the **frequency**). The **relative frequency** is $f_i = n_i/n$. Always $\\sum n_i = n$ and $\\sum f_i = 1$.


> [!EXAMPLE] Example 2: Sick days in a quarter for 30 employees
> **Days** $x_i$: 0, 1, 2, 3, 4.
> **Frequency** $n_i$: 9, 11, 6, 3, 1 (total 30).
> **Relative frequency** $f_i$: 0.300; 0.367; 0.200; 0.100; 0.033.
> **Reading it:** the most common value is 1 day. $9 + 11 + 6 = 26$ people were away for at most 2 days, about 86.7%.

## 2. The grouped table

When a variable is continuous or has too many values, split the data into **classes** (intervals):

1. Find the smallest and the largest value.
2. Choose the number of classes $k$, usually 5 to 10. Sturges' rule $k \\approx 1 + 3.322 \\log_{10} n$ can guide you, but prefer round numbers that are easy to read.
3. Find the width $h \\approx (x_{\\max} - x_{\\min})/k$ and round **up** to cover all the data.
4. Use half-open intervals $[a; b)$ so that each value belongs to **one** class only.
5. Count the frequencies and write the **class midpoint** $x_i = (a + b)/2$, which you will need for calculations.


> [!EXAMPLE] Example 3: Weekly study time of 50 students
> The data (made up for practice) run from 0.5 to 19.5 hours. Sturges suggests about 6.6 classes, but we choose 5 classes of 4 hours because they are easy to read: $(19.5 - 0.5)/5 = 3.8$, rounded up to 4.
> **The table below will be used until the end of Chapter 5.**

| Class (hours) | Midpoint $x_i$ | Frequency $n_i$ | Relative frequency |
| :---: | :---: | :---: | :---: |
| $[0; 4)$ | 2 | 4 | 0.08 |
| $[4; 8)$ | 6 | 11 | 0.22 |
| $[8; 12)$ | 10 | 18 | 0.36 |
| $[12; 16)$ | 14 | 12 | 0.24 |
| $[16; 20)$ | 18 | 5 | 0.10 |
| **Total** | | **50** | **1.00** |

## 3. Choosing a chart

- **Bar chart** for discrete or category data: the bars are **separate**.
- **Histogram** for grouped data: the bars **touch**. If all classes have the same width, the height is proportional to the frequency.

For the table above, the histogram has one peak at $[8; 12)$ and falls on both sides, much like a bell. That is a good sign before using formulas based on the normal distribution. Grouping has a price: the original values are lost, so figures calculated from a grouped table are only **approximate**.`,n4ybbb1fz5:V,"1wutp7i2rop":"How does a random sample differ from an observed sample?",ttfgbsyd6j:R,"26bv7jdaubr":"How do stratified and cluster sampling differ?",nsbivd1jmi:Y,"1p1d5e8fbax":"Midpoint of the class $[a; b)$","54wpbfrm1l":"Sample mean from a frequency table","1s8z7oz8s7a":"From the sample variance to the adjusted variance",vpapd2wyzx:D,"10m7imrlpfu":"$s_x$, because it divides by $n - 1$","2ew2fcq8nla":"Standard error of the sample mean","2cizpi7j45y":"To cut the standard error in half, what must the sample size be?","1wgejgltwsv":"Four times as large",v10hc28ne3:U,"10v400hwjbj":"A fixed number of the population","19zluc1627i":"The sample size divided by the population size",mxyrodm43c:G,"184b5l1rasb":"The probability of choosing one person","1iav3v058xb":"$f = m/n$. It estimates the population proportion $p$.","279k7wtrj1c":"Which quantity estimates the population variance without bias?","8q5236yieu":"The adjusted sample variance $s^2$, divided by $n - 1$","1encxkforr2":"The sample variance divided by $n$",lr9owk6bln:Z,m8ku6dg4uy:K,e8khu98mhe:Q,"1lod27ykte1":"A university wants every year of study in the sample, in proportion to its size. Which sampling plan fits?",gpq03b95fh:J,umsh54mm4i:ee,mota7b71f5:te,"13wy1ehq4pc":"Asking volunteers online","1avfswbgbq0":"Stratified sampling takes people from every group in proportion, so no year is missed.","1oyh4ohzg5f":"Why are statistics from a grouped table only approximate?","2cidtnwwuwa":"Because grouped tables always miss some data","1gtma7vdvl4":"Because we divide by $n - 1$",myz72acp5o:ne,"255vfn9atu0":"Because every value in a class is replaced by the midpoint","15kvusdc95i":"Grouping loses the original values. If you still have the raw data, calculate from it.","18c3diwz45g":"A sample has $n = 25$ and a sample variance (divided by $n$) of 2.4. What is the adjusted sample variance?",luz8kvcveg:ae,"2bjn19dkiq6":"2.4",qyhitinzt4:"2.6",r3o56v7vfy:"2.5","2ahirvcmy8n":"$s^2 = \\frac{25}{24} \\times 2.4 = 2.5$. The adjusted variance is always a little larger.",bcgtmrnuw3:oe,"1s9ki92lt8r":"4.33","1hwp4g1futj":"3.33","2c34xprutv7":"4.4","15f2lnjq9kg":"$(2 \\times 3 + 5 \\times 4 + 3 \\times 6)/10 = 4.4$. You get 4.33 if you forget the frequencies.",fecpbf0bvo:se,"7o5e4kahb":"1,296","22tfom0sy75":"$12/\\sqrt{n} = 1$ gives $n = 144$, four times as many. Doubling to 72 is not enough.","26splbdg77b":'While entering data you see a form that says "190 hours of study a week". Which response is the most careful and honest?',qaofz1ytt6:ie,"18ly5nh31ix":"Check the original form or the person, and record the reason if you correct or remove it",xrhcoemb6h:re,y8tszgqx0b:he,rk2uibc1t7:le,"26q7jmy2km3":"$A$ and $B$ are independent events. Which formula is right?",q9mseouomj:de,lflnb896d3:$e,bqidpt8bw6:ce,"2g8860yy8xi":"It always decreases as $x$ grows","51laeahpqa":"It can be larger than 1","26wsoaed0vo":"Its values add up to 1","190ci09cd4b":"$F(x)$ adds up probability, so it only rises or stays the same, from 0 to 1.","1lziv6vltcb":"In a grouped table, which number of each class do we use for the sample mean?","1tqj8w8fno8":"The left end","28zxaba4fal":"The midpoint","264etfg4618":"The right end","1i0e5gk2am6":"The width",f8ca1llnyc:ue,"126r9vefzkx":"A team has 6 men and 4 women. Choose 3 people with exactly 2 men and 1 woman. How many ways are there?",mdoo2w7or:pe,"259opdj60rd":"Two shooters fire independently and hit with probabilities 0.7 and 0.6. What is the probability that at least one hits?","1as7m5cd4em":"1.3",ggfykq1e2k:me,"1ly18owzdai":"0.65",ddjap67qrt:fe,mrcbq61zgc:ye,"12kq23hxhhs":"$X$ has the distribution $P(X = 1) = 0.3$; $P(X = 2) = 0.2$; $P(X = 4) = 0.4$; $P(X = 0) = 0.1$. Find $P(X \\ge 1)$.",v856p9acr8:"0.6",t8l1pvf92y:"0.3",u7b3hmdyga:"0.9","208d90r5fjw":"$1 - P(X = 0) = 1 - 0.1 = 0.9$. The value 0.6 is $P(X > 1)$, which leaves out 1.",j7i1h8ppke:be,"2fvtqqej0p5":"7.2",cxt473306d:ge,"1gblib4jdzc":"$\\frac{36}{35} \\times 7 = 7.2$. You multiply by $\\frac{n}{n-1}$, so the result must be above 7.","9s4t4rf9h":"You get $P(A) = 1.12$. What should you do first?","1p8xbaha580":"Round it down to 1","1lwgbavzbw5":"Check the work, because a probability can't be more than 1","1tudd7wi6q0":"Write 112%","1ofpawmk9un":"Choose the closest option and move on",z90mi0vqd:ve,"2181i8flv18":"5% of people have a disease. A test has 90% sensitivity and gives a false positive in 10% of healthy people. One person tests positive. About how likely is it that they have the disease?",smsyryvy7t:we,"136y89kvuq5":"A club invites 3 guests. Each accepts with probability 0.2, independently. What is the probability that at least one accepts?","24a18bv0f5t":"0.008","1sxwm3jjrie":"0.512","1uiypfyv6c6":"0.488","2byb86c0yz1":"$1 - 0.8^3 = 0.488$. The value 0.512 is the probability that no one accepts.","23j7mjk00kr":"Processing time is normal with mean 145 seconds and standard deviation 10 seconds. About what share of files take more than 160 seconds? Use $\\Phi(1.5) = 0.933$.","1suku50o8oi":"6.7%",rah73vjxw0:xe,r5fm9w54ts:ke,"19guwxzfim0":"$z = (160 - 145)/10 = 1.5$ and $1 - 0.933 = 0.067$. The value 93.3% is the share below 160 seconds.","2k3ncvgoej":"A group of 4 must survey 200 students from 4 faculties in 5 days. Which plan is both scientific and realistic?",jk1lpkljo8:qe,fcnqw0iwdz:Ae,"1h2uelyxf59":"Each member asks 50 close friends",y3eni363um:Te,mcogvy6d12:_e,"206wmclngkr":`> Lesson question: **there are two scales. Scale A always adds 2 kg. Scale B is sometimes over and sometimes under, but right on average. Which one is "better"?**

After this lesson, you can explain the three standards of a good estimator and give point estimates of a mean, a proportion and a variance *(CLO1, CLO2)*.

## 1. The idea of estimation

The population has an unknown parameter $\\theta$, such as $\\mu$, $p$ or $\\sigma^2$. **Estimation** uses a sample to make a well-founded guess about $\\theta$. There are two kinds of answer:

- **Point estimate:** one number. "Students study 10.24 hours a week on average."
- **Interval estimate:** a range with a confidence level. "From 9.03 to 11.45 hours, with 95% confidence."

## 2. Three standards for a point estimator

Let $\\hat{\\theta}$ be a function of the sample used to estimate $\\theta$.

| Standard | Meaning | Picture it |
| :--- | :--- | :--- |
| **Unbiased** | $E(\\hat{\\theta}) = \\theta$ | After many shots, the center of the holes is the bullseye |
| **Consistent** | As $n$ grows, $\\hat{\\theta}$ gets close to $\\theta$ (in probability) | More data brings you closer |
| **Efficient** | Unbiased, with the **smallest** variance among unbiased estimators | The holes are closest together |

Back to the scales: scale A is **biased**, and weighing many times does not help. Scale B is unbiased but varies. Still, if you know for sure that A always adds 2 kg, you just subtract it. A known bias can be fixed. An **unknown** bias is the dangerous one.

## 3. Point estimates of the main parameters

| Parameter | Point estimate | Properties |
| :--- | :---: | :--- |
| Mean $\\mu$ | $\\overline{x}$ | Unbiased, consistent; efficient when $X$ is normal |
| Proportion $p$ | $f = m/n$ | Unbiased, consistent, efficient |
| Variance $\\sigma^2$ | $s^2$ | Unbiased, consistent; $\\hat{s}^2$ is biased but still consistent |


> [!EXAMPLE] Example 1: Comparing two estimators
> Take a sample of $n = 2$ from a population with mean $\\mu$ and variance $\\sigma^2$. Consider $T_1 = \\frac{X_1 + X_2}{2}$ and $T_2 = \\frac{X_1 + 2X_2}{3}$.
> **Unbiased?** $E(T_1) = \\frac{\\mu + \\mu}{2} = \\mu$, $\\quad E(T_2) = \\frac{\\mu + 2\\mu}{3} = \\mu$. Both are unbiased.
> **Variance:** $Var(T_1) = \\frac{\\sigma^2 + \\sigma^2}{4} = 0.5\\sigma^2$, $\\quad Var(T_2) = \\frac{\\sigma^2 + 4\\sigma^2}{9} \\approx 0.556\\sigma^2$.
> **Conclusion:** $T_1$ is more efficient because it varies less. The plain average uses every unit equally, so it is a good choice.`,"51xaw9zbkr":`> Lesson question: **does "the 95% confidence interval is 9.03 to 11.45 hours" mean that 95% of students study for a time in that range?**

After this lesson, you can build a confidence interval for the mean in three cases and explain the confidence level correctly *(CLO1, CLO2, CLO4)*.

## 1. The idea

In Lesson 3.3, $\\overline{X}$ varies around $\\mu$ with standard error $\\sigma/\\sqrt{n}$. So if you take $\\overline{x}$ and go out a distance $\\varepsilon$ on both sides (the **margin of error**, or precision), you have a good chance of "catching" $\\mu$:

$$\\mu \\in (\\overline{x} - \\varepsilon; \\ \\overline{x} + \\varepsilon)$$

The **confidence level** $1 - \\alpha$ (usually 90%, 95% or 99%) is the success rate of the **method**: if you repeat the sampling many times, about 95% of the intervals will contain $\\mu$. It does **not** describe 95% of the students. The interval 9.03 to 11.45 is about the population **mean**. The study times of single students are spread much more widely.

## 2. Choosing the formula

| Case | Margin of error $\\varepsilon$ |
| :--- | :--- |
| $\\sigma$ known ($X$ normal or $n \\ge 30$) | $z_{\\alpha/2} \\cdot \\frac{\\sigma}{\\sqrt{n}}$ |
| $\\sigma$ unknown, $n \\ge 30$ | $z_{\\alpha/2} \\cdot \\frac{s}{\\sqrt{n}}$ |
| $\\sigma$ unknown, $n < 30$, $X$ normal | $t_{\\alpha/2;\\,n-1} \\cdot \\frac{s}{\\sqrt{n}}$ |

Learn these $z$ values: **1.645** (90%), **1.96** (95%), **2.576** (99%). Student's $t$ distribution has thicker tails than the normal, to make up for using $s$ in place of $\\sigma$. For large $n$, $t$ is close to $z$, so many textbooks allow $z$ from $n \\ge 30$.


> [!EXAMPLE] Example 2: Large sample: study time
> From the table in Chapter 3: $n = 50$, $\\overline{x} = 10.24$, $s = 4.383$. Confidence level 95%.
> **Step 1:** $\\sigma$ is unknown and $n \\ge 30$, so use $z = 1.96$.
> **Step 2:** $\\varepsilon = 1.96 \\times \\frac{4.383}{\\sqrt{50}} \\approx 1.21$.
> **Step 3:** $\\mu \\in (9.03; \\ 11.45)$.
> **Conclusion:** with 95% confidence, the mean study time of all students is between 9.03 and 11.45 hours a week. For 99% confidence the interval widens to $(8.64; \\ 11.84)$: **more certainty costs precision**.

> [!EXAMPLE] Example 3: Small sample: syrup bottles
> Nine syrup bottles labeled 100 ml give $\\overline{x} = 99.5$ ml and $s = 0.6$ ml. The volume is normally distributed. Confidence level 95%.
> **From the table:** $n - 1 = 8$ degrees of freedom, $t_{0.025;\\,8} = 2.306$.
> **Calculate:** $\\varepsilon = 2.306 \\times \\frac{0.6}{\\sqrt{9}} \\approx 0.46$, so $\\mu \\in (99.04; \\ 99.96)$.
> **Comment:** the whole interval is below 100 ml. This suggests the machine underfills, and Chapter 5 will test it.

When $\\sigma$ is known: a packing machine has $\\sigma = 2$ g and 25 packs average $\\overline{x} = 50.6$ g. Then $\\varepsilon = 1.96 \\times 2/\\sqrt{25} = 0.784$ and $\\mu \\in (49.82; \\ 51.38)$.`,"2bzsybz386p":`> Lesson question: **17 of 50 students study 12 hours or more. Should you write "34% of the university's students study 12 hours or more"?**

After this lesson, you can build confidence intervals for a proportion and a variance, and know when the formulas apply *(CLO1, CLO2, CLO4)*.

## 1. Confidence interval for a proportion

$$p \\in (f - \\varepsilon; \\ f + \\varepsilon), \\qquad \\varepsilon = z_{\\alpha/2}\\sqrt{\\frac{f(1-f)}{n}}$$

Condition: the sample has at least about 10 units **with** the property and 10 **without** it, so $nf \\ge 10$ and $n(1-f) \\ge 10$. Then the normal approximation is good enough. Some textbooks use 5.


> [!EXAMPLE] Example 4: Share of students who study 12 hours or more
> $n = 50$, $m = 17$, so $f = 0.34$. Check: 17 and 33 are both at least 10.
> $\\varepsilon = 1.96 \\times \\sqrt{\\frac{0.34 \\times 0.66}{50}} \\approx 0.131$
> **Result:** $p \\in (0.209; \\ 0.471)$.
> **Meaning:** the true share could be anywhere from 21% to 47%. "34% of the university's students" is too certain. Write: "about 34%, plus or minus 13 percentage points, with 95% confidence".

## 2. Confidence interval for a variance

In production and health care, **steadiness** matters as much as the mean. A machine that fills 100 ml on average but swings between 90 and 110 is still useless. When $X$ is normal:

$$\\sigma^2 \\in \\left(\\frac{(n-1)s^2}{\\chi^2_{\\alpha/2;\\,n-1}}; \\ \\frac{(n-1)s^2}{\\chi^2_{1-\\alpha/2;\\,n-1}}\\right)$$

The chi-square distribution $\\chi^2$ is not symmetric, so you need **two** table values, and the interval is not of the form "plus or minus $\\varepsilon$". In this course $\\chi^2_{\\alpha}$ has area $\\alpha$ to its **right**, so $\\chi^2_{\\alpha/2}$ is the larger number. It goes in the denominator and gives the **lower** limit.

> [!EXAMPLE] Example 5: How steady is the filling machine?
> Ten bottles give $s = 0.2$ ml. The volume is normal, confidence level 95%.
> **Table with 9 degrees of freedom:** $\\chi^2_{0.025} = 19.02$, $\\chi^2_{0.975} = 2.70$.
> **Calculate:** $\\sigma^2 \\in \\left(\\frac{9 \\times 0.04}{19.02}; \\ \\frac{9 \\times 0.04}{2.70}\\right) \\approx (0.019; \\ 0.133)$.
> **Standard deviation:** take the square root of both ends: $\\sigma$ is between 0.14 and 0.37 ml. Ten bottles give a rather wide interval.

> [!TIP] Vietnam perspective: reading the sensitivity of a test
> A Ho Chi Minh City study published in 2010 used an NS1 strip test on 245 confirmed dengue patients, and 151 were positive. The sample proportion is $f = 151/245 \\approx 0.616$.
> The 95% confidence interval is $0.616 \\pm 0.061$, from 55.5% to 67.7%. So a negative result on this strip **does not rule out dengue**: it misses between about one third and almost half of patients.
> Source: [Tricou et al., BMC Infectious Diseases, 2010](https://www.ncbi.nlm.nih.gov/pmc/articles/PMC2895602/). The interval was calculated by our editors.`,cx477zo1vh:ze,"180jd20elhz":"What does unbiased mean?","2ahattayiav":"The expected value of the estimator equals the parameter: $E(\\hat{\\theta}) = \\theta$",t0ptphiixi:Ce,"1uc0n824laa":"1.645; 1.96; 2.576","760lu4l23h":"When do you use $t$ and not $z$?","1sc1sifeag":"When $\\sigma$ is unknown, the sample is small ($n < 30$) and the population is normal","2fklr8gt49n":"Margin of error for a proportion","2336rqmqzvr":"What does 95% confidence mean?","3kest7964a":"If you repeat the sampling many times, about 95% of the intervals contain the true parameter","1e2u2jg4l24":"If confidence goes up and $n$ stays the same, what happens to the interval?","2f68ep7hkxt":"It gets wider, so it is less precise","2okb9qvf6b":"With no information about the proportion, which $f$ do you use for the sample size?",n7c0ix9iql:Pe,"1kcgf4jrfak":"How do you round a sample size?","2e5pnh18ix5":"Always up","28cmmi6nbmy":"Which estimator of the population variance $\\sigma^2$ is unbiased?","1y2z3v2s519":"The sample standard deviation $s$","1dus132ugb9":"The adjusted sample variance $s^2$","2rmufkaqve":"The square of the sample mean",cmdk9msqri:Ee,ltp59r8v0l:je,"1u8fusrnlsf":"1.96",fyw4pzap0o:Xe,"1doam5xk3xi":"2.576","3vg56ubu2o":"0.95","1cd5k6adlms":"$\\alpha/2 = 0.025$, so $\\Phi(z) = 0.975$ and $z = 1.96$. The value 1.645 is for 90% confidence.",jea8oueazp:Le,"3mn4iianws":"95% of customers gave 7.1 to 7.9","2ap67yxoa39":"The method gives an interval that contains the true mean in about 95% of samples","1xz4fvxkbca":"95% of the sample data lie in this interval","181vxdv6u0m":"The sample mean has a 95% chance of being outside","650egaw8cm":"The confidence level describes the method for estimating the population mean, not single customers.","2gdieqh1dos":"You measure 16 products. The population is normal and $\\sigma$ is unknown. Which critical value do you use for the mean?",d21d0g0ykc:Be,"19svehauxdu":"$t$ with 16 degrees of freedom","1yng68h5im8":"$\\chi^2$ with 15 degrees of freedom","2delh9qig0x":"$t$ with 15 degrees of freedom",d3htyvevui:We,sfo5b69d3s:Ie,a1npr8m9k1:Fe,"22zux2qwysn":"(79.80; 80.20)","29dci76w1pn":"(77.42; 82.58)","8s14vsdi1":"(78.04; 81.96)","245ayrmbgdj":"$\\varepsilon = 1.96 \\times 10/\\sqrt{100} = 1.96$. The interval (60.40; 99.60) comes from forgetting $\\sqrt{n}$.","1zqazdiohjk":"Of 400 products checked, 80 are defective. Which is closest to the 95% confidence interval for the defect rate?","1lem4zlkt8s":"(0.198; 0.202)",caebv6u735:Se,"1m7shxkze50":"(0.161; 0.239)",grf3736wvw:Oe,"26xv29nhq4":"$f = 0.2$ and $\\varepsilon = 1.96\\sqrt{0.2 \\times 0.8/400} \\approx 0.039$.","1ckdnw1zhai":"A pilot survey gives $s = 15$. You want the mean within 3 at 95% confidence. What is the minimum number of observations?","1ohqmv4nbkr":"$(1.96 \\times 15/3)^2 = 96.04$, rounded up to 97. With 96 observations the error is still slightly over 3.","3ibnmpngcb":"Your group needs 300 valid forms in 2 weeks. Last time only 50% of invited people replied. Which plan is the most scientific?","1dp2k5qycnx":"Invite exactly 300 people and wait until the last day",qh90mq1trq:He,"1h6eyxjouhq":"Invite 150 people and have each fill in two forms",o43x0opobp:Me,"1o2x0sz61a0":"$300/0.5 = 600$ people to invite. Filling in forms yourselves or twice falsifies the data.","131bwka6o24":`> Lesson question: **a clinic says 80% of its patients are satisfied. You ask 200 people and only 74% are. Is the clinic wrong, or is your sample low by chance?**

After this lesson, you can state the null and alternative hypotheses, tell the two types of error apart and explain the conclusion correctly *(CLO1, CLO4, CLO5)*.

## 1. The null and alternative hypotheses

A **statistical hypothesis** is a statement about a population parameter. We always write two opposite statements:

- **Null hypothesis** $H_0$: what we accept for now. It always contains the equal sign, for example $H_0: p = 0.8$.
- **Alternative hypothesis** $H_1$: what we need evidence to say, for example $H_1: p < 0.8$.

A test is like a trial. $H_0$ is "the defendant is innocent". The court convicts only when the evidence is strong enough. If the evidence is weak, it says "not enough evidence". It does not prove innocence. So we write **"there is not enough evidence to reject** $H_0$" and avoid writing "$H_0$ is true".

$H_1$ decides the rejection region. Choose it **before** you look at the data:

| Type | $H_1$ | Reject when | Words in the question |
| :--- | :---: | :---: | :--- |
| Two-sided | $\\mu \\ne \\mu_0$ | $\\lvert z \\rvert > z_{\\alpha/2}$ | different, changed, is it true |
| Right-sided | $\\mu > \\mu_0$ | $z > z_{\\alpha}$ | increased, higher, exceeds |
| Left-sided | $\\mu < \\mu_0$ | $z < -z_{\\alpha}$ | decreased, lower, falls short |

## 2. Two types of error

| | $H_0$ is really true | $H_0$ is really false |
| :--- | :--- | :--- |
| **Reject** $H_0$ | **Type I error**, probability $\\alpha$ | Correct, probability $1 - \\beta$ (the power) |
| **Do not reject** $H_0$ | Correct, probability $1 - \\alpha$ | **Type II error**, probability $\\beta$ |

$\\alpha$ is the **significance level**, usually 0.05 or 0.01. For the same sample size, a smaller $\\alpha$ means a larger $\\beta$. To reduce both, you need a larger sample.

> [!EXAMPLE] Example 1: Which error is worse?
> $H_0$: this person is healthy. $H_1$: this person has the disease.
> **Type I:** tell a healthy person that they are ill. They worry and pay for one more test.
> **Type II:** tell an ill person that they are healthy. They lose the chance of early treatment.
> **Lesson:** no single $\\alpha$ is right everywhere. Think about the result of each error before you choose.

## 3. The p-value

The **p-value** is the probability of a result **at least as far off as your sample** if $H_0$ is true. The smaller the p-value, the harder it is to get this sample under $H_0$. The rule: **reject** $H_0$ **when** $p < \\alpha$. This always gives the same conclusion as comparing with the critical value.

The p-value is **not** the probability that $H_0$ is true, and it does not say how large the difference is.

## 4. The five steps of a test

1. Name the parameter and write $H_0$ and $H_1$.
2. Choose the significance level $\\alpha$.
3. Choose the formula and calculate the test statistic.
4. Compare it with the critical value, or compare the p-value with $\\alpha$.
5. State the conclusion **in the words of the problem**, with the significance level.`,yeoezb4pl:Ne,"1qaos00svr":`> Lesson question: **74% against 80%: is a gap of 6 percentage points among 200 people real evidence?**

After this lesson, you can test a claim about a proportion and tell "statistically significant" from "important in practice" *(CLO1, CLO2, CLO4, CLO5)*.

## 1. The formula

$$z = \\frac{f - p_0}{\\sqrt{\\frac{p_0(1 - p_0)}{n}}}$$

The denominator uses $p_0$, **not** $f$, because we work in a world where $H_0$ is true. This is different from the interval in Lesson 4.3. Condition: $np_0 \\ge 10$ and $n(1 - p_0) \\ge 10$ (some books use 5).


> [!EXAMPLE] Example 4: The claim that 80% of patients are satisfied
> Of 200 patients chosen at random (data made up for practice), 148 are satisfied, so $f = 0.74$. Is the true share **lower** than 80%? Use $\\alpha = 0.05$.
> **Steps 1 and 2:** $H_0: p = 0.8$; $H_1: p < 0.8$; $\\alpha = 0.05$.
> **Condition:** $200 \\times 0.8 = 160$ and $200 \\times 0.2 = 40$, both at least 10.
> **Step 3:** $z = \\frac{0.74 - 0.8}{\\sqrt{0.8 \\times 0.2/200}} \\approx -2.12$.
> **Step 4:** $-2.12 < -1.645$, so reject $H_0$. The p-value is about 0.017.
> **Step 5:** at the 5% level, the data show that satisfaction is below 80%. With only 100 people and the same 74%, $z = -1.5$ and there is not enough evidence to reject $H_0$.

## 2. Statistically significant, but does it matter?

- **A very large sample** makes even a tiny difference "statistically significant". Always report the **size of the difference** and a confidence interval too.
- **A very small sample** can miss a big difference. "Not rejected" with $n = 15$ says almost nothing.
- **Testing many hypotheses and reporting only the "hits"** distorts science. If you test 20 true null hypotheses at $\\alpha = 0.05$, you reject one by mistake on average.


> [!TIP] Vietnam perspective: sex ratio at birth and the power of sample size
> The National Statistics Office reports 110.1 boys per 100 girls born in 2025, so the share of boys is $110.1/210.1 \\approx 0.524$. The natural level is about 105 to 106 boys per 100 girls. With 105.5, $p_0 \\approx 0.5134$.
> The gap is only a little over 1 percentage point. **Suppose** a survey has 1,000 births: $z \\approx 0.67$, and the gap is not detected. With 10,000 births, $z \\approx 2.12$, and it is. To see a small change in a population, you need a lot of data.
> Source: [National Statistics Office, 2026](https://www.nso.gov.vn/bai-top/2026/11/thong-cao-bao-chi-bao-cao-quoc-gia-ve-dang-ky-va-thong-ke-ho-tich-nam-2025-va-bao-cao-thuc-trang-va-xu-huong-nguyen-nhan-tu-vong-tai-viet-nam-giai-doan-2021-2025/); [UNFPA and GSO, 2021](https://vietnam.unfpa.org/sites/default/files/pub-pdf/20210308_srb_factsheet_vie_final_0.pdf). The test was calculated by our editors.

> [!WARNING] Common exam mistakes
> **Writing** $H_0$ **without the equal sign.** The equal sign always belongs to $H_0$.
> **Using 1.96 for a one-sided test at 5%.** One side is 1.645.
> **Concluding that "**$H_0$ **is true".** Say only that there is not enough evidence to reject it.
> **Forgetting the minus sign** in a left-sided test: compare with $-z_{\\alpha}$.

## Exercises and self-check

1. The announced mean delivery time is 30 minutes. For 64 orders, $\\overline{x} = 31.5$ minutes and $s = 6$ minutes. At the 5% level, is delivery **slower** than announced?
2. A supplier promises a defect rate of at most 5%. Of 400 products, 26 are defective. At the 5% level, is there enough evidence that the promise is broken?
3. For question 2, write the conclusion in two sentences for someone who has not studied statistics.


*Answers: (1)* $z = 2.00 > 1.645$*, reject* $H_0$*: delivery is slower than announced. (2)* $f = 0.065$, $z \\approx 1.38 < 1.645$*, not enough evidence. (3) For example: "The defect rate in the sample is 6.5%, above the promised level. But this gap could still be due to chance, so check more products before you complain."*

---

### Further open resources
- [OpenStax, Introductory Statistics 2e](https://openstax.org/books/introductory-statistics-2e/pages/9-introduction), Chapter 9 on tests with one sample.`,"1uho1l8q2aj":"Which hypothesis always has the equal sign?","1m4xmym3tma":"What is a type I error?","70d8snq2n5":"Rejecting $H_0$ when it is true, with probability $\\alpha$",d3z3ragwmp:Ve,"1ayuwm9978y":"Not rejecting $H_0$ when it is false, with probability $\\beta$","1xfygw0utul":"The p-value rule","1off3m9fhsh":"Reject $H_0$ when $p < \\alpha$",hmdlpxtcsl:Re,"11j2o3e10zm":"1.645; 1.96","8s0i61fmm1":"Test statistic for a mean, large sample","2df61k22qx8":"When testing a proportion, does the denominator use $f$ or $p_0$?",vnqpivvsse:Ye,"23eecc4kz04":"How are a two-sided test and a confidence interval linked?","11lxueu0fe6":"If $\\mu_0$ is outside the $1 - \\alpha$ interval, reject $H_0$ at level $\\alpha$","28ppoothd4z":"When does a type I error happen?","21t08o6daqr":"$H_0$ is not rejected although it is false",f3d16tfsy2:De,"1aj2uh8q1wc":"$H_0$ is rejected although it is true","1elch40kp91":"The sample size is too large",so95qwogi:Ue,"19kcq52k1ib":"Given the p-value and the significance level $\\alpha$, when do we reject $H_0$?","1lihs1qqkwi":"When $p < \\alpha$","1dzafdf1hrp":"When $p > \\alpha$",dhf8ibv8o5:Ge,"2farwacbxuh":"When $p > 0.5$",gs6nytfol:Ze,"694tzmrwzg":"A center wants to check whether the mean score is higher than 65 after changing textbooks. Which pair of hypotheses is right?","1b4xw865ekc":"The equal sign goes in $H_0$, and what you want to show goes in $H_1$. Hypotheses are about the population mean $\\mu$, not the sample mean.","2dl8vgr2gf7":"A test gives a p-value of 0.03. Which statement is right?","27gpxtqp3qm":"The probability that $H_0$ is true is 3%","22bxnl1qaw6":"The real difference is 3%",afosd7vapa:Ke,l6bofxhh3v:Qe,"1tvjd97wxmv":"$0.01 < 0.03 < 0.05$. The p-value is not the probability that $H_0$ is true.","6v8ekzisk9":"$n = 100$, $\\overline{x} = 52$, $s = 8$. You test $H_0: \\mu = 50$. What is the test statistic $z$?","1qusb07ghrs":"0.25","2c0yl4mbe4z":"$z = (52 - 50) \\times 10/8 = 2.5$. You get 0.25 if you forget $\\sqrt{n}$.",h5j4lwomtx:Je,bus63jogtb:et,d3mt6npjch:tt,"2afejq95rla":"Yes, because $z = 2.4 > 1.645$","1dq167nmeyu":"No, because $z = 2.4 < 2.576$","128eruu7bvn":"$z = \\frac{0.56 - 0.5}{\\sqrt{0.5 \\times 0.5/400}} = 2.4$. A right-sided test at 5% uses 1.645. The value 2.576 is for two sides at 1%.","16pwwsrzhrf":"Sixteen tablets (weight is normal) give $\\overline{x} = 251.2$ mg and $s = 2$ mg. The standard is 250 mg. Test two-sided at 5%, with $t_{0.025;\\,15} = 2.131$. Which conclusion is right?","16loq9ygef2":"$t = 2.4 > 2.131$, reject $H_0$: the mean weight is not 250 mg","1i8w2ps2ik9":"$t = 0.6$, not enough evidence to reject $H_0$",ev39ew5f8z:nt,"28ajs5rpigl":"$t = 9.6$, reject $H_0$",et1fyttrnw:at,a17w8cg4w8:ot,e46wb1iwvr:st,"28r743sjxsv":"Say that 20 were tested, treat this result as a hint and check it with a new sample","21q2oou0snh":"State that the other 19 null hypotheses are all true","1fuzvqvjrih":"Change $\\alpha$ to 0.10 to get more results","8ifsfvf77q":"With 20 tests at 5%, you expect one wrong rejection on average. Hiding the number of tests is dishonest.","41m7xsxtx2":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI for comments on the wording of the form and for spelling. The group must collect the data, choose the formulas, calculate and conclude. State clearly: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 3 to 5, weeks 4 to 6. Topic **One question, one sample, one conclusion**: use data you collect to answer a question from your field or student life *(CLO2, CLO3, CLO4, CLO5)*:

1. **Choose the question (week 4):** you need one variable you can measure (hours of sleep, steps, waiting time) and one yes/no question.
2. **Plan the sampling (week 4):** who is the population, how will you choose people, who does what and by when. The minimum sample is 40.
3. **Collect (week 5):** ask for consent, record no names and don't ask for private health information. Write down how many people refuse.
4. **Summarize:** a frequency table, one chart, the mean, the adjusted standard deviation and the sample proportion.
5. **Estimate:** a 95% confidence interval for the mean and for the proportion, each with one sentence of explanation.
6. **Test:** one hypothesis written **before** you collect the data, in five steps.
7. **Look back:** where could the sample be biased, and what would you change next time?

**Hand in:** a report of 3 to 4 pages and the data file with all identifying details removed.

**Before you hand it in, check:** was your sample really random? If it was a convenience sample, say so and limit your conclusion to the people you asked.

**About grading:** the syllabus has no graded group work. Our editors added this assignment to train CLO3 to CLO5. The sample size and page count are suggestions of this open course.`,dmm1tiosrh:it,"5pu8x7sqfa":"Clear population, selection method, roles and deadlines; everyone takes part.",dhcafobo27:rt,"1j63oo9nm3x":"Frequency table, sample statistics, intervals and the test use the right formulas under the right conditions.","1lkn5bp1gpg":"Problem solving and explanation (CLO4)","1hyjma1r7n7":"The conclusion answers the original question in plain words and does not go beyond the data.","1fpc3imkafl":"Honesty and reflection (CLO5)",l46vp2enrr:ht,"40ni9doj00":"What is the addition rule for any two events $A$ and $B$?",b6rqfil13n:lt,"23htc5336kb":"If $X \\sim B(n; p)$, what is the variance of $X$?",t116ss5uyk:dt,"1ojpdk9s21i":"Which quantity is an unbiased estimator of the population mean $\\mu$?","1qlxydd48ny":"The sample variance",ae6pwrncyq:$t,"2b3re8yuk9x":"The largest value in the sample","1b5d6iddod2":"The sample size","18q8x8ni740":"$E(\\overline{X}) = \\mu$ for any sample size.","1yb7ozuldvh":"The significance level $\\alpha$ is the probability of what?","88ha6rw7dz":"Not rejecting $H_0$ when it is false","1lsb6fmjkkt":"$H_0$ being true","11xnb8hjq0a":"$H_1$ being true","1hx4ixbjgep":"Rejecting $H_0$ when it is true","1zs61eltt4a":"It is the largest probability of a type I error that we accept.","1yg1j5ldb31":"A plate has 1 letter (from 26) and 3 digits. Repeats are allowed. How many plates are there?","1m8ghx9asx1":"18,720","1vruebz5v6n":"26,000",gfcd8ftph3:ct,"1luagl82kzm":"$P(A) = 0.7$, $P(B) = 0.4$, $P(AB) = 0.3$. Find $P(A + B)$.","1q5984m5myn":"0.28","2fo13mdnc7s":"$0.7 + 0.4 - 0.3 = 0.8$. You get 1.1 if you forget the common part.",xw1favni7v:ut,"1dplcmm3lcc":"0.841","170j3hgm59u":"0.159","4jivapo82w":"0.579","2fh3zksq3nm":"$\\sigma = \\sqrt{25} = 5$, so $z = (105 - 100)/5 = 1$. The 25 in the notation is the variance.","1ay5qmaa8uy":"The sample size stays the same and confidence rises from 95% to 99%. What happens to the interval?","1u18ch377wb":"It gets narrower","12cx9weca7l":"It gets wider",mk8ks6vdt0:pt,o0jula7hbr:mt,a7vpk140l6:ft,"1xym4vbdoq9":"You want to know whether waiting time has decreased from the old 20 minutes. Which hypotheses should you use?",zblc4ikeu1:yt,"1z4gnisn1iy":"Which step comes before you calculate the sample size for a survey?","1yr2xkjaj7g":"Enter the data in Excel","21gjj8zayc":"Write the conclusion","1xp3q0w91de":"Choose a chart for the presentation","1y20up5bcbm":"Agree on the goal, the acceptable margin of error and the confidence level","1mlhy2ff4sk":"The formula needs $\\varepsilon$ and $z$, and both come from the goal.","26lg44u62qb":"A test does not give the result the group hoped for. Which attitude suits a scientist best?","25vbn28rech":"Report the true result, look again at the sampling and suggest what to study next",nscf6r4eru:bt,"21fc72skl0q":"Switch to a one-sided test to reject more easily",jnkc3khd2m:gt,"2g9jyvouvrg":'"Not rejected" is information too. Changing the data or the rules after seeing the result is dishonest.',"16m8ro2i3lg":"A sample has $x_i$ = 5, 6, 8 with $n_i$ = 20, 30, 50. What is the sample mean?",uk9zmq3a9e:vt,xusvrwedxy:"6.8","1w6v06f16gr":"$(20 \\times 5 + 30 \\times 6 + 50 \\times 8)/100 = 6.8$.","1o5z8zr0d4q":"Three lines make 50%, 30% and 20% of the output, with defect rates of 4%, 2% and 5%. What is the overall defect rate?",wm9lrpi4h5:wt,"1g1xyqtqhy7":"3.6%",nqyy6xeo61:xt,"10h25whp02f":"Each device works with probability 0.9, independently. The probability that all 10 devices in a batch work is closest to which number?","1yts6s247r0":"0.651",g2py56jnjc:kt,"1mg89rrbvzn":"0.099","2be0dac87u3":"$0.9^{10} \\approx 0.349$. Each device is good, but it is hard for the whole batch to be good.","1fuv7eagddd":"A website gets 2 error reports a day on average, following a Poisson distribution. What is the probability of a day with no reports?","1uo7xsapaat":"$P(X = 0) = e^{-2} \\approx 0.135$. The value 0.271 is the probability of exactly 1 report.","165pljqruft":"A sample of 100 bills has mean 150 and $s = 20$ (thousand dong). What is the 95% confidence interval for the mean?","1tuo4xf42u4":"(146.08; 153.92)",jna5alub22:qt,"23eudkrvnb":"(149.61; 150.39)",bcxcd8ic8v:At,fr8ff6fk7m:Tt,"26xrfjvhssr":"You plan to estimate a proportion within 10 percentage points at 95% confidence, with no earlier information. At least how many valid forms do you need?","1r2vsn1hc9l":"$1.96^2 \\times 0.25/0.1^2 = 96.04$, rounded up to 97.",krphx2vqso:_t,bsjpy21coq:zt,"1b0otck3ai5":"Yes, $z \\approx 2.95 > 1.645$",luv542j2of:Ct,"16h8yzgd0ay":"You can't decide because $\\sigma$ is unknown",x7cr0r2ujb:Pt,"1z0sklhihuk":"$n = 64$, $\\overline{x} = 74$, $s = 16$. Test $H_0: \\mu = 70$ against $H_1: \\mu \\ne 70$. Which conclusion is right?","1b9k8b0x66o":"$z = 0.25$, not rejected at any level","1bsnoksp2oa":"$z = 2$, rejected at both 5% and 1%","2ds7f67ax6z":"$z = 2$, rejected at 5% but not at 1%","20zc015r1v0":"$z = 2$, not rejected at 5%","1fwvzhh5eiq":"$z = (74 - 70) \\times 8/16 = 2$, between 1.96 and 2.576.","26c2y2lr9l2":"You find a formula mistake in a group report you already handed in, and it changes the conclusion. What should you do?",rvpzlq099j:Et,"1hejz6oqw6i":"Change only the last number to match the old conclusion",fjz9zd4uze:jt,"1dvtoc6f9tx":"Tell the group and the lecturer, hand in a corrected version and say what was wrong","3ztu8rqlcn":"Being careful and honest includes correcting mistakes openly. A wrong conclusion can lead to a wrong decision.",g4efrsvod6:Xt,nk5cm294on:Lt,rjcv3qofp1:Bt};export{ot as a17w8cg4w8,Fe as a1npr8m9k1,ft as a7vpk140l6,$t as ae6pwrncyq,X as aea0w465le,Ke as afosd7vapa,x as b1jwpyvxrr,F as b23srqgmvd,lt as b6rqfil13n,oe as bcgtmrnuw3,At as bcxcd8ic8v,ce as bqidpt8bw6,zt as bsjpy21coq,et as bus63jogtb,Se as caebv6u735,Ee as cmdk9msqri,ze as cx477zo1vh,ge as cxt473306d,E as cylikhzruc,Be as d21d0g0ykc,We as d3htyvevui,tt as d3mt6npjch,Ve as d3z3ragwmp,fe as ddjap67qrt,Nt as default,rt as dhcafobo27,Ge as dhf8ibv8o5,it as dmm1tiosrh,j as do8717hhhz,z as dowy9n8vfa,st as e46wb1iwvr,d as e6et40o8v,Q as e8khu98mhe,p as e8zbd2lcn1,W as ehh4fwc964,at as et1fyttrnw,nt as ev39ew5f8z,O as ewoydovkro,De as f3d16tfsy2,ue as f8ca1llnyc,Ae as fcnqw0iwdz,se as fecpbf0bvo,jt as fjz9zd4uze,v as fkp0690gpn,l as fqgkyzb481,f as fqowwt5qoj,Tt as fr8ff6fk7m,Xe as fyw4pzap0o,kt as g2py56jnjc,Xt as g4efrsvod6,ct as gfcd8ftph3,me as ggfykq1e2k,J as gpq03b95fh,Oe as grf3736wvw,Ze as gs6nytfol,T as h1nku9p2rj,Je as h5j4lwomtx,B as h5p3oqlguc,s as h7k1ndph1h,q as h8c9f4hf3,m as hjm7hzzvqk,Re as hmdlpxtcsl,M as j3gdeym9ch,be as j7i1h8ppke,Le as jea8oueazp,t as jj3cz7n5uy,qe as jk1lpkljo8,qt as jna5alub22,gt as jnkc3khd2m,$ as jtlc3pzgbd,g as jyi8cbzpkg,u as k3nx07jssl,_t as krphx2vqso,c as ktrtvdlq1f,k as kvb9yw2sv1,ht as l46vp2enrr,Qe as l6bofxhh3v,$e as lflnb896d3,Z as lr9owk6bln,je as ltp59r8v0l,Ct as luv542j2of,ae as luz8kvcveg,_ as m4woj2dqlo,K as m8ku6dg4uy,_e as mcogvy6d12,pe as mdoo2w7or,w as mgth31tfmo,pt as mk8ks6vdt0,te as mota7b71f5,ye as mrcbq61zgc,G as mxyrodm43c,ne as myz72acp5o,V as n4ybbb1fz5,Pe as n7c0ix9iql,Lt as nk5cm294on,xt as nqyy6xeo61,Y as nsbivd1jmi,bt as nscf6r4eru,I as nsprd2dchl,N as ntgi2h22d6,mt as o0jula7hbr,Me as o43x0opobp,L as pjq0uy6z6k,de as q9mseouomj,ie as qaofz1ytt6,He as qh90mq1trq,Wt as qklizygfke,h as qrki1zdn35,H as qsiontz2o1,It as qyhitinzt4,Ft as r3o56v7vfy,ke as r5fm9w54ts,xe as rah73vjxw0,S as raii7k2kuz,Bt as rjcv3qofp1,A as rjgqkhp5ss,le as rk2uibc1t7,Et as rvpzlq099j,Ie as sfo5b69d3s,we as smsyryvy7t,Ue as so95qwogi,Ce as t0ptphiixi,dt as t116ss5uyk,e as t19gtml3b6,Ot as t8l1pvf92y,R as ttfgbsyd6j,Ht as u7b3hmdyga,vt as uk9zmq3a9e,ee as umsh54mm4i,C as urehbm9paa,n as ursd6dfm29,i as uydtmd0arm,U as v10hc28ne3,P as v5w34wvtiv,St as v856p9acr8,Ye as vnqpivvsse,D as vpapd2wyzx,wt as wm9lrpi4h5,a as x5jw1ih2lz,Pt as x7cr0r2ujb,b as xp7ytgrrm6,re as xrhcoemb6h,Mt as xusvrwedxy,ut as xw1favni7v,Te as y3eni363um,he as y8tszgqx0b,Ne as yeoezb4pl,o as ygorcfptqa,ve as z90mi0vqd,yt as zblc4ikeu1,y as zs9thzjtgg,r as zx5mpnmqzg};

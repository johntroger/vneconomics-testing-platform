const e=`## 1. What will this course help you do?

After the course you can **turn a messy sales file into a decision backed by numbers**: clean data, build a star schema, search for causes with OLAP, run a simple predictive model, make a clickable Power BI report and present it in two minutes to the person who decides.

The course follows the syllabus **Business Intelligence (079784)** of the Digital Economics program, 3 credits, **150 hours**: 30 hours of theory, 30 of practice and 90 of self-study, over 10 weeks. The syllabus asks for no earlier course. You only need to know spreadsheets; the Python, SQL and Spark code is given for you to read and rerun.

**Books in the syllabus:**

- Gendron (2013), *Business Intelligence Applied*, Wiley.
- Dang Quang Vang and Pham Quang Huy (2024), *Business Intelligence with Pro Power BI Desktop* (in Vietnamese), Youth Publishing House.
- Reza Rad (2018), *Pro Power BI Architecture*, Apress, and Larson (2020), *Data Analysis with Microsoft Power BI*, McGraw-Hill. The ideas still hold; screens and licenses have changed.

The lessons, examples and questions here were **written by our editors** from public sources named in each lesson, and do not copy the books. Where they differ, follow your textbook and lecturer.

**Added to the syllabus:** its goals speak a lot about Power BI but its chapters do not cover it, so the course adds Chapter 5 (Power Query, model, DAX, charts, interaction) and Chapter 6 (KPIs, access rights, cost, data quality, law, storytelling). Chapter 4 is rewritten around real use of Spark, and one dataset runs through the course. Features, prices and laws were checked up to 27 December 2026 and keep changing, so look them up again before use.

## 2. How should you study each lesson?

1. **Answer the lesson question** in one minute, before you look at anything else.
2. **Watch the video** and note one new thing and one thing to check. The videos come from outside channels, mostly in English, and their screens may be older than the lesson.
3. **Read the lesson and redo** the examples on the Pine Leaf data. Your numbers must match; when they do not, finding out why teaches the most.
4. **Use the flashcards** right after the lesson, then after one day and after four days.
5. **Take the quiz.** Below 70%, read the explanations and try again.

**10 weeks of 15 hours each:** Chapters 1 and 2 take one week each; Chapters 3 to 6 take two weeks each. Discussion in week 2, presentation in week 8, essay in week 10. If Chapter 4 is hard, read the examples and conclusions first and run the code later.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Discussion | 20% | Assignment 1 |
| Group presentation | 30% | Assignment 2 |
| Final essay (group) | 50% | Assignment 3 |

Your total **on this platform** has three parts: assignments 60%, quizzes 20% and lesson completion 20%. If you take this course at the university, your lecturer decides the official grade. The syllabus requires **at least 80%** attendance and 4.0 out of 10 to pass. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four rules for practice

- **No payment needed.** Power BI Desktop is free; the code runs on a personal computer or a free online notebook.
- **Do not use real customer data** without permission. The Pine Leaf data are simulated and free to use.
- **Reconcile first, conclude later.** Every new report must match at least three of the known numbers.
- **Say what you do not know.** Data show what happened; causes often lie outside the file.`,n=`> Lesson question: **the till already stores every receipt. Why do we need a "data warehouse" as well?**

After this lesson, you can say why a warehouse is kept apart from the sales system and read a data cube along three dimensions *(CLO1)*.

## 1. Three reasons not to question the till directly

- **It slows buyers down.** A question that scans two years of receipts may freeze the till at the busiest hour.
- **Each place writes differently.** One shop writes "Da Nang", another "DN"; online has customer codes, the counter may not.
- **The past is overwritten.** When a customer moves, the sales system keeps only the new address. A warehouse keeps both.

A **data warehouse** holds data gathered from many sources, for analysis. The classic definition names four features:

| Feature | Meaning | Bookshop example |
| :--- | :--- | :--- |
| Subject-oriented | Arranged by what you want to understand | Sales, customers, stock |
| Integrated | One name, one unit | "Da Nang" everywhere |
| Time-variant | Keeps history | Prices in 2025 and in 2026 |
| Non-volatile | Added to, rarely changed | Loaded once a night |

## 2. OLAP: one number from many sides

**OLAP** (online analytical processing) lets you turn a number along several **dimensions**: time, shop, category. Picture a Rubik's cube: each small cell is the revenue of one category, in one shop, in one month.

The table below is one face of that cube: 2026, in million VND.

| | Books | Stationery | Textbooks | Toys | Total |
| :--- | ---: | ---: | ---: | ---: | ---: |
| Sai Gon | 95.9 | 137.1 | 54.8 | 96.4 | 384.2 |
| Thu Duc | 60.4 | 91.6 | 41.4 | 70.1 | 263.6 |
| Da Nang | 77.4 | 68.4 | 45.4 | 70.1 | 261.3 |
| Can Tho | 49.3 | 64.3 | 30.5 | 51.0 | 195.0 |
| Online | 126.3 | 134.8 | 57.2 | 101.1 | 419.5 |

Totals may differ by 0.1 because of rounding.

> [!EXAMPLE] Example 3: Read one face of the cube in two minutes
> **Read across:** in four places stationery comes first. Only in Da Nang does stationery (68.4) trail both books and toys.
>
> **Read down:** Da Nang's total is close to Thu Duc's, but its stationery is 91.6 - 68.4 = VND 23.2 million lower.
>
> **Conclusion:** an odd cell is not an answer; it is the next question. Lesson 2.5 digs into exactly this cell.

> [!TIP] The first three dimensions of most firms
> When, where, what was sold. With these three clean, you can answer most questions in a weekly meeting.

> [!WARNING] A common mistake
> Calling a shared Excel file a "data warehouse". If anyone can edit it, nobody knows which copy is right and no history is kept, it is a shared folder, not a warehouse.

> Source: [Microsoft Learn: star schema, fact and dimension tables](https://learn.microsoft.com/power-bi/guidance/star-schema)`,t="Four levels of questions",o="Descriptive, diagnostic, predictive, prescriptive",s="Data warehouse",a="Dimension",r="A system that calculates options for a responsible person to choose from",i="Which sentence describes BI best?",h="A robot replacing managers",l="Predictive",c="Prescriptive",d="It may slow down selling, and each place records data differently",u="A warehouse separates analysis from selling and unifies the records.",m="Separate what the data show from a cause that must be verified",p="Up 85%",f="Down 9%",g="1.2 times",w="Profit falls from 40 to 80 - 60 = 20, so 40 / 20 = 2 times.",y=`> Lesson question: **where does a receipt from Can Tho travel before it becomes a dot on Ha's chart?**

After this lesson, you can draw the path of data and choose between a warehouse, a lake and a lakehouse for a given case *(CLO1, CLO2)*.

## 1. Four stages

1. **Sources:** tills, marketplaces, ads, the accountant's spreadsheets.
2. **Staging:** an exact copy, nothing changed. If something goes wrong, come back here.
3. **Warehouse:** clean data with common names and units. The part serving one department is a **data mart**.
4. **Presentation:** the data model and Power BI reports.

Many teams name the layers after medals: **bronze** is raw, **silver** is cleaned, **gold** is ready for reports. The names matter less than the rule: **nobody edits bronze, and nobody reports from bronze**.

## 2. Warehouse, lake or lakehouse?

| | Data warehouse | Data lake | Lakehouse |
| :--- | :--- | :--- | :--- |
| Holds | Organized tables | Any file: images, logs, tables | Lake files with a table layer on top |
| Shaped when | Before writing | When reading | Both |
| Strong at | Reliable reports | Cheap storage, machine learning | Serving both needs |
| Risk | Slow to add sources | Becomes a "swamp" nobody understands | Needs skilled people |

> [!EXAMPLE] Example 1: What should Pine Leaf choose?
> **Data:** three small tables, updated nightly, five report readers, one analyst.
>
> **A light option:** nightly CSV files go into a read-only "bronze" folder, Power Query cleans them, and the Power BI model is the "gold" layer.
>
> **When to upgrade:** when a second report needs the same numbers, or a refresh takes over 30 minutes. Then move silver and gold into a database.
>
> **Conclusion:** good architecture is the smallest one that meets the need, with a way to grow. (The 30-minute mark is a rule of thumb, not a standard.)

> [!TIP] Draw it on one sheet
> If you cannot draw the data path on one A4 page, others cannot maintain it. Put a person's name on every arrow.

> [!WARNING] A common mistake
> Buying a data lake "for later". If nobody records the source, date and meaning of columns, in six months nobody dares to use it.

> Source: common knowledge in the data field; the Pine Leaf case is fictional.`,b=`> Lesson question: **both "ask the data", so why does the cashier need one kind of system and Ha another?**

After this lesson, you can tell OLTP from OLAP by four signs and explain row and column storage *(CLO1)*.

## 1. Two jobs, two kinds of question

**OLTP** is online transaction processing: record a receipt, take one book off the stock, change a password. (The Vietnamese syllabus misspells this term.) **OLAP** is online analytical processing: add, compare and turn millions of old rows.

| Sign | OLTP | OLAP |
| :--- | :--- | :--- |
| Touches each time | A few rows | Thousands to billions of rows |
| Main action | Add, change, delete | Read and add up |
| Users | Cashiers, customers, apps | Managers, analysts |
| Worst fear | Losing or doubling a transaction | Reports that disagree |

The two queries below show the difference. The first touches one row; the second reads the whole table.

\`\`\`sql
SELECT line_id, product_id, qty, unit_price
FROM sales WHERE line_id = 18716
\`\`\`

\`\`\`text
line_id product_id qty unit_price
  18716        P02   1         78
\`\`\`

\`\`\`sql
SELECT year(date) AS year, count(DISTINCT order_id) AS orders,
       round(sum(qty * unit_price * (1 - discount))) AS revenue
FROM sales WHERE month(date) <= 11
GROUP BY year(date) ORDER BY year
\`\`\`

\`\`\`text
year orders revenue
2025   5447 1385945
2026   5909 1523573
\`\`\`

The revenue column is in thousand VND, so 1523573 means about VND 1,523.6 million.

## 2. Row storage and column storage

Imagine 19,465 slips of paper with 9 boxes each. To total the units sold you turn every slip to read one box. If someone had copied the "quantity" column onto one roll of paper, you would read only that roll.

> [!EXAMPLE] Example 5: Count the cells to read
> **Row storage:** 19,465 × 9 = 175,185 cells.
>
> **Column storage:** revenue needs three columns, qty, unit_price and discount: 19,465 × 3 = 58,395 cells, one third.
>
> **Plus compression:** store_id has only 5 different values, so "S1 repeated 40 times" can replace 40 entries.
>
> **Conclusion:** Power BI in Import mode also stores by column. Dropping unused columns and columns with too many different values is the fastest way to a lighter file.

> [!TIP] Ask "one row or the whole table?"
> If a question needs one receipt, use the sales system. If it needs a total, use the warehouse. Answer this and you have chosen 90% of the architecture. (The number is only a figure of speech.)

> [!WARNING] A common mistake
> Letting a report refresh every minute straight from the till "to keep it fresh". Cashiers wait, while Ha looks at it twice a week.

> Source: SQL run with DuckDB 2.0 on the simulated data, 27 December 2026.`,v="Dimension table",k='The answer to "one row is one..."',A="Reconciling",T="A list of shops",x="A fact table records events; the other three describe things or time.",D="One transaction touches a few rows and must be recorded correctly at once.",L="Roll-up",S="Slice",C="List prices change; old revenue must follow the old price.",N="It gives an error at once",I="It silently takes it as March",P="Both 3 and 11 are valid months, so there is no warning.",q="The data are wrong because a part exceeds the total",O="The total -20 = -26 + 6, so the rest rose by 6.",E="A clear decision question, a correct star schema, three OLAP operations with steps noted, three matching numbers, facts kept apart from causes.",R="Finding groups or patterns without answers",W="Using information that exists only after the event or comes from the test part",M="Overfitting",B="What is the first step of CRISP-DM?",z="Understand the business problem",V="You want to predict who leaves in the next 6 months. Which column is data leakage?",j="Overfitting",_="Why does kNN need scaling?",F='Of 500 test customers 50 left. What accuracy does "everyone stays" give?',Gn="0.6",Hn="0.3",U="The network, because its score is higher",G="Mix the two results at random",H=`> Lesson question: **if you may ask only three questions, what do you ask to know whether a customer is about to leave?**

After this lesson, you can calculate the Gini impurity of a question, read a decision tree and rewrite it as rules *(CLO1, CLO2)*.

## 1. A good question makes groups less mixed

A decision tree tries every question of the form "is this column above that number?" and picks the one that leaves the two branches **purest**. A common measure is **Gini**: 1 minus the sum of squared shares. A group of one kind has Gini 0; a half-half group has 0.5.

> [!EXAMPLE] Example 2: Score one question
> **Before:** 100 customers, 27 left. Gini = 1 - 0.27 × 0.27 - 0.73 × 0.73 = 0.394.
>
> **Ask:** "Away over 108 days?" Yes: 20 people, 15 left, Gini 0.375. No: 80 people, 12 left, Gini 0.255.
>
> **After:** 0.2 × 0.375 + 0.8 × 0.255 = 0.279. A drop of 0.115.
>
> **Conclusion:** the machine works this out for every possible question and takes the biggest drop, then repeats inside each branch. (Figures here are rounded for easy sums.)

## 2. A three-level tree in Spark

\`\`\`python
from pyspark.sql import SparkSession
from pyspark.ml import Pipeline
from pyspark.ml.classification import DecisionTreeClassifier
from pyspark.ml.feature import VectorAssembler
spark = SparkSession.builder.master('local[2]').getOrCreate()
c = spark.read.csv('customers.csv', header=True, inferSchema=True)
cols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']
train, test = c.randomSplit([0.75, 0.25], seed=7)
steps = [VectorAssembler(inputCols=cols, outputCol='features'),
         DecisionTreeClassifier(labelCol='churned', maxDepth=3, seed=1)]
model = Pipeline(stages=steps).fit(train)
rules = model.stages[-1].toDebugString
for i, name in enumerate(cols):
    rules = rules.replace(f'feature {i}', name)
print('\\n'.join(rules.split('\\n')[1:-1]))
model.transform(test).groupBy('churned', 'prediction').count() \\
     .orderBy('churned', 'prediction').show()
\`\`\`

\`\`\`text
  If (recency <= 72.5)
   If (complaints <= 0.5)
    Predict: 0.0
   Else (complaints > 0.5)
    If (late_orders <= 0.5)
     Predict: 0.0
    Else (late_orders > 0.5)
     Predict: 1.0
  Else (recency > 72.5)
   If (recency <= 108.5)
    If (spend <= 440.0)
     Predict: 1.0
    Else (spend > 440.0)
     Predict: 0.0
   Else (recency > 108.5)
    Predict: 1.0
+-------+----------+-----+
|churned|prediction|count|
+-------+----------+-----+
|      0|       0.0|  203|
|      0|       1.0|   42|
|      1|       0.0|   20|
|      1|       1.0|   52|
+-------+----------+-----+
\`\`\`

Read from the top: \`recency\` is the days since the last visit. Prediction 1.0 means "will leave". Of 317 test customers the tree finds 52 of the 72 leavers (72%) and raises 42 false alarms.

## 3. From tree to shop rules

1. Away over 108 days: call or write now.
2. Away 73 to 108 days with low spending (VND 440 thousand or less): send a voucher.
3. Away for less, but with **both** a complaint **and** a late delivery: the manager apologizes in person. It is the mix of the two that is dangerous.

The third rule is the gift of data mining: hard to see when each column is viewed alone.

> [!TIP] Let counter staff read the tree
> Ask: "Is any rule silly?" They often point at once to wrong data or a cause the table does not hold.

> [!WARNING] A common mistake
> Reading a rule as a cause: "being away 108 days makes customers leave". A long absence is a sign, not a cause. Forcing one visit with a gift improves the \`recency\` column but may not keep the customer.

> Source: [Spark MLlib guide: classification and regression](https://spark.apache.org/docs/latest/ml-classification-regression.html)`,X="Lazy evaluation",Y="Moving data between machines; usually the slowest step",Q="1 minus the sum of squared shares; 0 is a pure group",K="Convolution",J="Sliding a small window over a picture, multiplying and adding to find strokes",Z="Regression coefficient",$="How much the result changes when a factor rises by 1 unit, others unchanged",ee="Of those flagged, what share is right",ne="Of those who really are, what share is found",te="Points at the edge of the margin",oe="What does pooling in a CNN help with?",se="Turns pictures into customer tables",ae="August ads cost 10,380",re="A coefficient is the amount added to the base with other factors held equal.",ie="Making them visit once will keep them",Xn="0.5",he="1 - 0.5 × 0.5 - 0.5 × 0.5 = 0.5, the most mixed possible.",le="The machine flags 50 people and is right on 40; in fact 100 left. What are precision and recall?",ce="40% and 80%",Yn="0.4",de="Changes the filter context, then calculates",ue="Safe division; returns a blank when the denominator is 0",me="Date table",pe="Opens a detail page already filtered by the item clicked",fe="Power Query loads and transforms; DAX calculates; the other two are for interaction.",ge="CALCULATE accepts new filters or removes old ones.",we="The chart by shop shows five equal bars. What is the most common cause?",ye="The screen is too small",be="The customer table is missing",ve="What is easiest to read when comparing revenue of 12 shops?",ke="3D columns",Ae="12 speedometers",Te="The eye compares lengths on a common scale better than angles or areas.",xe="The date table includes December with no data yet, so the function takes the whole previous year.",De="230 / 1,000 = 23%; the average of 30% and 20% is 25%, which is wrong.",Le="10 times",Se="(150 + 120 + 90) / 3 = 120. The moving average falls more slowly than reality.",Ce="Report and slide design (CLO3)",Ne="A correct model, six measures, a fair comparison with last year, five numbers checked, a concrete proposal.",Ie="Technical support (CLO2)",Pe="Working slicer and drillthrough, with a backup copy.",qe="Timing (CLO3)",Oe=`> Lesson question: **if Ha's screen may hold only five numbers, which do you choose?**

After this lesson, you can write a definition card for a KPI, split a KPI into parts people can act on and lay out a one-screen dashboard *(CLO1, CLO3)*.

## 1. A KPI needs an owner

A **KPI** is a number tied to a goal and a person. "Revenue" is a figure; "monthly revenue of the Da Nang shop, target 10% above last year, owned by its manager" is a KPI. Fill in this card before drawing anything:

| Field | Example: gross margin |
| :--- | :--- |
| Which question? | Are we discounting too much? |
| Formula | Gross profit / revenue after discount |
| Source and refresh | Sales table, every morning |
| Target and limits | Above 35% green, 33% to 35% amber, below 33% red |
| Owner | Each shop manager |
| What if red? | Review this week's orders with over 15% off |

By this card the Online channel (30.0%) is red. The last field matters most: if nobody knows what to do when a number turns red, take it off the screen.

## 2. Split a KPI to see which lever to pull

> [!EXAMPLE] Example 1: Where did the 9.9% come from?
> **Formula:** revenue = orders × order value.
>
> **Orders (January to November):** 5,447 to 5,909, up 8.5%.
>
> **Order value:** VND 254.4 to 257.8 thousand, up 1.3%.
>
> **Together:** 1.085 × 1.013 = 1.099.
>
> **Conclusion:** the chain grew by winning more orders, hardly by larger ones. To grow further without more discounts, the open space is selling items together, which the basket rules of Lesson 3.5 suggest.

## 3. One-screen layout

1. **Top left:** the most important number, large, with its target.
2. **Top row:** three to five cards, same style, same comparison period.
3. **Middle:** one trend chart and one ranking chart.
4. **Bottom:** data date, owner, link to the detail page.

Microsoft's guide advises keeping the story on one screen without scrolling and putting the most important information top left, because most people read from left to right and top to bottom.

> [!TIP] Draw on paper first
> Ten minutes of pencil sketching with the person who will use it saves hours of changes in the software. When they point at a box and say "I need this in order to do something", the box stays.

> [!WARNING] A common mistake
> Setting a target for one number and forgetting the other side. If you reward revenue alone, staff will discount to hit the target. Pair it with a balancing number, such as margin.

> Source: [Microsoft Learn: dashboard design tips](https://learn.microsoft.com/en-us/power-bi/create-reports/service-dashboards-design-tips)`,Ee=`> Lesson question: **how can the Da Nang manager see only Da Nang's numbers while everyone uses one report?**

After this lesson, you can describe the path of a report, write a row-level security rule and work out the cost for a small business *(CLO2, CLO4)*.

## 1. From Nam's computer to Ha's phone

1. **Publish:** send the file from Power BI Desktop to a **workspace** in the Power BI Service.
2. **Schedule refresh:** data reload every morning. If the source sits on a company computer, a gateway is needed.
3. **Package it as an app** and give it to viewers. They do not see draft pages.
4. **Watch usage.** A report nobody opens for three months should go.

Publishing to the Service needs a school or work account and a Pro or trial license. Without one, handing in the \`.pbix\` file with a PDF copy is enough for every task here.

## 2. Row-level security (RLS)

**RLS** filters which rows a person may see. In Desktop go to **Modeling**, **Manage roles**, create a role and write a DAX condition on the stores table:

\`\`\`dax
-- one role per shop
stores[store] = "Da Nang"

-- or one role for everyone, if stores has a column manager_email
stores[manager_email] = USERPRINCIPALNAME ()
\`\`\`

Because the filter runs from stores to sales, the Da Nang manager sees only Da Nang lines in every chart. Three points from Microsoft's documentation: **RLS applies only to workspace Viewers**, not to Admins, Members or Contributors; it filters rows and **does not hide columns**; someone in several roles sees the union of them.

## 3. Working out the cost

List prices on a comparison site dated 5 November 2026: Desktop is free; Pro is USD 14 per user per month; F64 capacity on a long commitment is about USD 5,002.67 a month. Below F64 even viewers need Pro; from F64 they do not.

> [!EXAMPLE] Example 2: What does Pine Leaf pay?
> **Users:** Ha, Nam and 5 managers: 7 people.
>
> **Pro:** 7 × 14 = USD 98 a month, USD 1,176 a year.
>
> **Break-even with F64:** 5,002.67 / 14 = 357 people. (This ignores that report authors still need Pro.)
>
> **Hidden cost:** Nam spends 6 hours a week keeping data clean, 312 hours a year, far dearer than the licenses.
>
> **Conclusion:** small firms use Pro. Budget for cleaning and training hours too.

## 4. Why do reports go unused?

An article from May 2026 cites a figure that only about 29% of licensed employees really use BI tools. Its origin is not clear, so treat it as a hint and not a certain fact. Common reasons: reports built around the data person's wishes, numbers that differ from accounting, nobody trained, and no meeting that uses the report. The cheapest cure: open the report in the Monday meeting, every week.

> [!TIP] Test roles with "View as"
> In Desktop go to **Modeling**, **View as** and pick the role. The Da Nang role's revenue for 11 months of 2026 must be VND 261.3 million, not 1,523.6.

> [!WARNING] A common mistake
> Using "Publish to web" for easy sharing. Anyone with the link can see it, rivals included, and RLS does not help. Use it only for data that are already public.

> Source: [Microsoft Learn: row-level security](https://learn.microsoft.com/power-bi/enterprise/service-admin-rls); [Power BI pricing, Mammoth](https://mammoth.io/blog/power-bi-pricing/); [Why BI dashboards go unused](https://www.business-analysis.ca/blog/why-bi-dashboards-go-unused-2026-adoption-gap)`,Re=`> Lesson question: **you have found that Da Nang lost its stationery sales. So what?**

After this lesson, you can write a one-page decision note, work out the payback time of an option and present it in two minutes *(CLO1, CLO3, CLO4)*.

## 1. The six-box decision page

| Box | Content for Da Nang |
| :--- | :--- |
| 1. What happened? | From July to November stationery fell from VND 44.2 to 15.8 million on last year |
| 2. Why does it matter? | VND 10.9 million of gross profit lost in five months |
| 3. Possible causes | A new rival, a moved shelf, missing stock. Not yet known, go and look |
| 4. Options | Restore the corner, replace it with toys, or do nothing |
| 5. Proposal | A 3-day visit, then an 8-week trial of restoring it |
| 6. How will we know? | Weekly stationery revenue compared with the other four places |

Box 3 is where data people must be modest. Sales data show **where** and **since when**; to learn **why** you must phone or visit the shop.

## 2. Work out an option

> [!EXAMPLE] Example 4: Is restoring the stationery corner worth it?
> **Cost (assumed):** VND 6 million for shelves and new stock.
>
> **Recovery (assumed):** half of what was lost. 10.9 / 2 = VND 5.45 million of gross profit in five months, or 1.09 million a month.
>
> **Payback:** 6 / 1.09 = 5.5 months.
>
> **If only a quarter comes back:** 6 / 0.545 = 11 months.
>
> **Conclusion:** worth trying if a quarter or more returns and Ha accepts waiting a year. Give both cases so that the decision maker sees the risk.

## 3. Two minutes with Ha

1. **Conclusion first (15 seconds):** "Da Nang needs its stationery corner back. I am asking for VND 6 million for an 8-week trial."
2. **One picture (45 seconds):** two revenue lines, stationery and the rest, parting in July.
3. **Money (30 seconds):** VND 10.9 million of profit lost, payback 5.5 to 11 months.
4. **What we do not know (15 seconds):** the real cause; the answer comes after a 3-day visit.
5. **Ask for a decision (15 seconds):** "May I go there this Wednesday?"

## 4. The decision log

Each decision takes four lines: date, decision, the numbers it rested on, review date. Six months later the log shows what the organization has learned and which data were truly useful. No software sells this part of BI.

Real projects also start with people. In July 2026 a training firm reported teaching Power BI to managers of CADIVI, an electric cable company. The article is promotional and gives no measured results. That is the question to ask of every success story: **which number changed?**

> [!TIP] Count decisions, not dashboards
> At the end of the quarter ask: "What did this report make us change?" If there is no answer, merge or drop it.

> [!WARNING] A common mistake
> Choosing the option first and then hunting for numbers to defend it. Before opening the data, write down which number would make you **drop** your proposal.

> Source: [Power BI at CADIVI, GEM Global](https://gemglobal.edu.vn/en/cong-ty-cp-day-cap-dien-viet-nam-cadivi-ung-dung-power-bi-trong-phan-tich-du-lieu-va-ra-quyet-dinh-kinh-doanh/)`,We="Orders × order value",Me="A shared space in the Power BI Service where reports are published and managed",Be="The customer knows the purpose and actively agrees; silence is not consent",ze="What, why it matters, causes, options, proposal, how to check",Ve="Records the date, the decision, its numbers and the review date",je="What turns a figure into a KPI?",_e="It has many digits",Fe="It has a target and an owner",Ue="Without a target and an owner, a number leads to no action.",Ge="What is RLS for?",He="To limit the rows each person may see",Xe="To make charts prettier",Ye="Each role has a filter condition; viewers see only matching rows.",Qe="RLS runs only at weekends",Ke="DAX cannot filter text",Je="A file has no names but keeps the city, card tier, visits and exact spending. Which comment is right?",Ze="Safe to share freely",$e="Safe if sent as a PDF",en="Consent, as they did not object",nn="Up 8%",tn="No change",on="A firm has 25 users and Pro costs USD 14 per user per month. What is the yearly cost?",sn="USD 1,680",an='"I used Spark and DAX"',rn="9 / 1.5 = 6 months. A good sentence has a request, a number and a condition.",hn="Five balanced parts with clear links.",ln="A number behind every claim, facts kept apart from causes, other explanations considered.",cn="Store product photos",dn="Write advertisements",un="Charts and software are means; the purpose is the decision.",mn="Extract, delete, print",pn="Which is the fact table in Pine Leaf's star schema?",fn="The table of sales lines",gn="Facts are measured events with quantities and money; the others describe.",wn="Pivot",yn="Going from a summary to more detail is drill-down.",bn="This year has 9 months so far with revenue 540. Last year had 700 in total and 500 in its first nine months. What is the fair growth?",vn="In Power BI, what is a formula calculated under the current filters called?",kn="Let the software guess",An="Read each style in its own format",Tn="Guessing may turn 1 November into 11 January.",xn="Very good because it is above 70%",Dn="It finds 73% of the leavers",Ln="It has overfitted",Sn='No better than guessing "everyone stays"',Cn="45 / 75 = 60%. The 45 / 60 = 75% is precision.",Nn="Each extra VND 1 of ads goes with VND 4 of revenue, and the gross margin is 30%. What does each VND 1 of ads earn or lose?",In="Earns VND 3",Pn="A speedometer",qn="Your group has 12 minutes to present to a shop owner. What should come first?",On="The history of Power BI",En="A list of all data tables",Rn="The conclusion and the decision needed",Wn="A bar chart's axis starts at 200 and the bars are 220 and 260. How many times taller does the second look?",Mn="The visible heights are 20 and 60, three times, while the real rise is only 18%.",Bn="You want a public AI assistant to write a DAX formula. Which way is suitable?",zn="A BI tool you know is retiring a feature. Which reaction shows a learning attitude?",Vn="Two group members get different revenue figures. What should come first?",jn="Take the average of the two",_n="Vote",Fn="Most differences come from definitions or filters, not from adding up.",Un="VNEconomics Editorial Board",Qn={u81p6dbxc9:e,"1ch5ymbqmkq":`**Pine Leaf Books** is a fictional bookshop chain used throughout the course. All numbers were simulated by computer for practice and belong to no real business. Money is in **thousand VND**, except in sales_raw.csv, which uses VND.

## 1. Six data files

| File | Rows | One row is | Used in chapter |
| :--- | ---: | :--- | :---: |
| [sales.csv](https://staging-store.vneconomics.com/assets/bint01/sales.csv) | 19,465 | One item on one receipt, 1 January 2025 to 30 November 2026 | 1 - 6 |
| [products.csv](https://staging-store.vneconomics.com/assets/bint01/products.csv) | 24 | One product | 1 - 6 |
| [stores.csv](https://staging-store.vneconomics.com/assets/bint01/stores.csv) | 5 | One place of sale | 1 - 6 |
| [customers.csv](https://staging-store.vneconomics.com/assets/bint01/customers.csv) | 1,200 | One card holder | 3, 4, 6 |
| [ads.csv](https://staging-store.vneconomics.com/assets/bint01/ads.csv) | 115 | Ad spending of one place in one month | 4 |
| [sales_raw.csv](https://staging-store.vneconomics.com/assets/bint01/sales_raw.csv) | 75 | Uncleaned Da Nang lines, November 2026 | 2, 5 |

Click a file name to download it, or copy the link into Power BI (**Get data**, **Web**). In Python you can also read straight from the link:

\`\`\`python
import pandas as pd
base = 'https://staging-store.vneconomics.com/assets/bint01/'
sales = pd.read_csv(base + 'sales.csv', parse_dates=['date'])
print(len(sales))
\`\`\`

The SQL in the lessons runs in DuckDB, Chapter 3 uses pandas and scikit-learn, and Chapter 4 uses PySpark (which needs Java). All are free.

## 2. Data dictionary

| Column | Meaning | Unit or example |
| :--- | :--- | :--- |
| line_id, order_id | Line and receipt codes; a receipt may have several lines | O00001 |
| date | Date of sale | 2026-11-30 |
| store_id, product_id, customer_id | Keys to the dimension tables | S3, P12, C0578 |
| qty | Quantity | pieces |
| unit_price | Price of one item before discount | thousand VND |
| discount | Discount rate | 0.05 = 5% |
| unit_cost | Cost of one item (products table) | thousand VND |
| ad_spend | Ad spending in the month (ads table) | thousand VND |
| visits, spend | Visits and money spent (customers table) | times; thousand VND |
| recency | Days since the last visit | days |
| churned | Has the customer left? | 1, 0 |

**Formulas:** revenue = qty × unit_price × (1 - discount); gross profit = revenue - qty × unit_cost. The customers table is a separate snapshot for data mining practice: its visits and spend columns do **not** add up to the sales file.

## 3. The known numbers

Check every report and every AI answer against this table. Unit: million VND, except orders and order value.

| Figure | Jan to Nov 2025 | Full year 2025 | Jan to Nov 2026 |
| :--- | ---: | ---: | ---: |
| Revenue | 1,385.9 | 1,530.6 | 1,523.6 |
| Gross profit | 478.5 | 531.1 | 526.1 |
| Orders | 5,447 | 6,016 | 5,909 |
| Order value (thousand VND) | 254.4 | 254.4 | 257.8 |
| Sai Gon | 385.3 | | 384.2 |
| Online | 300.8 | | 419.5 |
| Da Nang | 275.2 | | 261.3 |
| Thu Duc | 259.9 | | 263.6 |
| Can Tho | 164.8 | | 195.0 |

Numbers are rounded, so sums may differ by 0.1. After cleaning, sales_raw.csv has 70 rows, 117 items and VND 9,776,000.

## 4. Formula sheet

| Name | Formula | Lesson |
| :--- | :--- | :---: |
| Fair growth | This period / the same months last year - 1 | 1.1 |
| Overall margin | Total gross profit / total revenue, never an average | 5.3 |
| Precision, Recall | Right flags / all flags; right flags / all real cases | 4.6 |
| Gini | 1 - sum of squared shares | 4.2 |
| Cut-off for offers | Cost / (save rate × profit per customer) | 4.6 |
| Break-even ad coefficient | 1 / gross margin | 4.5 |
| Revenue | Orders × order value | 6.1 |`,"16ioqalrpe":"The page [Star schema for Power BI](https://learn.microsoft.com/power-bi/guidance/star-schema) is official Microsoft documentation. As you read, look for three things: how dimensions differ from facts, why to write measures instead of letting the software sum columns, and what a surrogate key is. Then compare with the table in Lesson 2.2.","22ae7j09qjy":`> Lesson question: **the report says revenue is down 0.5% this year. Should the bookshop owner worry?**

After this lesson, you can explain BI in your own words, place a business question at the right level and spot an unfair comparison *(CLO1)*.

## 1. BI is not a piece of software

**Business Intelligence (BI)** is how an organization collects, cleans, arranges and presents data so that the people in charge decide better. Power BI, Tableau or Excel are only tools. With a tool but no question, all you get is pretty charts.

The whole course follows **Pine Leaf Books**, a fictional bookshop chain with four shops (Sai Gon, Thu Duc, Da Nang, Can Tho) and an online channel. Ha is the owner and Nam is the analyst. The data are simulated: 19,465 sales lines from 1 January 2025 to 30 November 2026.

| Link in the chain | At Pine Leaf Books | Studied in |
| :--- | :--- | :---: |
| Data | Each line on a receipt | 1 |
| Store and clean | Join five places of sale, fix typing errors | 2 |
| Find patterns | Who is about to leave, what sells together | 3, 4 |
| Present | A clickable Power BI report | 5 |
| Decide | Who does what, by when | 6 |

## 2. Four levels of questions

1. **Descriptive:** what happened? What was November's revenue?
2. **Diagnostic:** why? Which shop, which category pulled it down?
3. **Predictive:** what is likely next? Which customers may not come back?
4. **Prescriptive:** what should we do? To whom is an offer worth sending?

Traditional BI is strong at the first two levels. Data mining in Chapters 3 and 4 opens the next two. Do not skip levels: predicting from a wrong number only makes you wrong faster.

> [!EXAMPLE] Example 1: Down 0.5% or up 9.9%?
> **First report:** 2025 earned VND 1,530.6 million and 2026 earned VND 1,523.6 million, down 0.5%.
>
> **What Nam noticed:** 2026 has only 11 months of data. Compare 11 months with 11 months.
>
> **Redo it:** January to November 2025 earned VND 1,385.9 million. 1,523.6 / 1,385.9 = 1.099, up 9.9%.
>
> **Conclusion:** both numbers are correct, but only one answers the question. A BI analyst first asks "compared with what?"

## 3. Who uses BI, and for what?

| User | Weekly question | Needs to see |
| :--- | :--- | :--- |
| Ha, the owner | Where am I needed? | A few figures, one alert |
| Shop manager | My shop against last month? | Own figures, by day |
| Nam, analyst | Why did the number move? | Details down to each line |

A BARC survey of 1,579 people in the field, published in late 2025, ranked **data quality management** the most important trend (7.9 out of 10), while AI agents scored only 4.5. Practitioners value foundations over new toys.

> [!TIP] Write the question before opening the software
> Use this form: "Who am I, what must I decide, by when, and which number would change my mind?" If no number would change your mind, you do not need a report.

> [!WARNING] A common mistake
> Comparing an unfinished year with a full one, a Tet month with an ordinary month, or a new shop with a ten-year-old one. The software still draws the chart and gives no warning.

> Source: [BARC Trend Monitor 2026, distributed by Denodo](https://pages.denodo.com/rs/731-CUA-342/images/251203-BI-Analytics-Trend-Monitor-26.pdf)`,"1z3ckzf062a":`> Lesson question: **the bookshop has 19,465 sales lines in two years. Is that big data?**

After this lesson, you can describe big data with the five Vs and decide whether a problem needs big data technology *(CLO1, CLO2)*.

## 1. The five Vs

| | Meaning | Pine Leaf Books | A large marketplace |
| :--- | :--- | :--- | :--- |
| **Volume** | How much | Under 1 MB | Millions of orders a day |
| **Velocity** | How fast it arrives | Dozens of lines a day | Non-stop, every second |
| **Variety** | How many kinds | Sales tables | Tables, images, video, clicks |
| **Veracity** | How reliable | Some typing errors | Fake orders and reviews |
| **Value** | Worth when used | Very high with the right question | Very high, and costly |

The last V decides the first four. Data lying on a server earns nothing; it only costs storage and raises the risk of leaks.

## 2. How much data does the world create?

Each unit is about 1,000 times the one before: MB, GB, TB, PB, EB, ZB. IDC says the world generates over 274.4 ZB of data in 2026 and may reach 718.5 ZB in 2030. Yet installed storage is only about 13 ZB. Most data are created and then lost, like camera footage overwritten after a few weeks.

> [!EXAMPLE] Example 2: When will the bookshop have big data?
> **Today:** the file sales.csv is about 0.9 MB for 23 months, nearly 0.04 MB a month.
>
> **Suppose 1,000 times more:** 40 MB a month, 480 MB a year, about 4.8 GB in ten years. A laptop with 16 GB of memory can still open it.
>
> **Conclusion:** Pine Leaf does not need big data technology. It needs clean data and clear questions. So do most small firms.

## 3. Three questions before you spend

1. **Does it fit on one machine?** If the data fit in the memory of one good machine, ordinary tools (Power BI, DuckDB, pandas) are faster and cheaper than a system of many machines.
2. **Is it needed every second?** Blocking card fraud, yes. A weekly meeting, no.
3. **Who will use the result?** With no specific user, do not collect yet.

You should still know big data technology, because you may work for a bank, a telecom firm or a marketplace where one day brings more data than the bookshop's whole life. Chapter 4 teaches Spark for those cases.

> [!TIP] Ask "how many rows, how many columns, how many more each day"
> These three numbers tell you which tool you need faster than any sales demo.

> [!WARNING] A common mistake
> Thinking that more data is automatically right. A million answers from people who like answering surveys are still biased. More data shrinks random error; it does not remove bias.

> Source: [IDC, 9 November 2026: data and storage in the age of generative AI](https://www.idc.com/resource-center/blog/beyond-the-prompt-the-hidden-data-and-storage-implications-of-generative-ai/)`,due4c2kl0b:n,"1pk784004sr":`> Lesson question: **if you cut prices by 15% to win customers back, how much more must you sell just to stand still?**

After this lesson, you can classify a decision, choose a type of support system and build a what-if table with a break-even point *(CLO1, CLO2, CLO4)*.

## 1. Three kinds of decision

| Kind | Example | Role of the machine |
| :--- | :--- | :--- |
| Structured | Reorder when stock falls below 20 | Acts by rule |
| Semi-structured | Should stationery be discounted? | Calculates options, people choose |
| Unstructured | Should we open a shop in Hanoi? | Supplies background |

A **decision support system (DSS)** is made for the middle kind: part can be calculated, part needs judgment. DSSs are often sorted into five types by what they rely on:

- **Data-driven:** BI reports, warehouses.
- **Model-driven:** what-if tables, forecasts.
- **Knowledge-driven:** expert rules, AI assistants.
- **Document-driven:** searching contracts and old minutes.
- **Communication-driven:** shared boards for group decisions.

## 2. What-if analysis

Since July 2026, stationery in Da Nang has dropped sharply after a rival opened nearby (an invented situation). The manager suggests a 15% price cut. Before nodding, calculate.

> [!EXAMPLE] Example 4: The break-even point of a price cut
> **Data:** for every VND 100 of stationery sold, goods cost VND 64 and gross profit is VND 36.
>
> **With a 15% cut:** the price is 85, the cost still 64, the profit 21.
>
> **Volume needed:** 36 / 21 = 1.71. You must sell 71% more units just to keep the old profit.
>
> **Conclusion:** 15% sounds small but takes away 42% of the profit on each item. The right question is: is there any reason to expect 71% more units?

Repeat for several cuts and you have a decision table:

| Cut | Profit per 100 of old price | Extra volume needed |
| ---: | ---: | ---: |
| 5% | 31 | 16% |
| 10% | 26 | 38% |
| 15% | 21 | 71% |
| 20% | 16 | 125% |

> [!TIP] Always add a "do nothing" row
> It is the fairest baseline and sometimes the best choice. Giving the stationery shelf to toys, which earn about 43% gross profit, is another option.

> [!WARNING] A common mistake
> Letting the system decide and then saying "the computer said so". It does not know that the rival is about to close or that staff are leaving. A person must sign and be responsible.

> Source: the DSS types are common knowledge in the field; figures come from the simulated Pine Leaf data.`,"2f6kb69mcq4":`> Lesson question: **if you type "why is Da Nang down?" and the machine answers at once, what is left for the analyst?**

After this lesson, you can name what AI does well and badly in BI, and verify an AI answer in four steps *(CLO2, CLO4)*.

## 1. Where does AI sit in BI?

| Task | What AI does | People still must |
| :--- | :--- | :--- |
| Asking data | Answers questions in plain words | Check the figure and the period |
| Writing formulas | Drafts DAX and SQL | Test against known numbers |
| Building reports | Suggests pages and charts | Remove needless charts |
| Summaries | Writes a description | Separate description from cause |

## 2. The situation in December 2026

AI tools change every month, so read this as a snapshot taken on 27 December 2026 and look it up again before use.

- **The December 2026 Power BI Desktop** (posted 15 December) connects Copilot in reports with Fabric IQ, a layer describing what the company's data mean.
- **The old Q&A feature is being retired:** on the iOS app from 22 January 2027 and elsewhere from February 2027. Many books and videos still teach it.
- **The standalone Copilot page** is also reported to end in mid-January 2027; the Copilot pane inside reports stays.
- **It is not free:** Copilot in Power BI needs paid capacity, from F2 at about USD 262.80 a month on a comparison site dated 5 November 2026. You do not need to buy it for this course.

## 3. Four steps to check an AI answer

1. **Ask what it calculated:** which column, which filter, from which date to which.
2. **Compare with a number you know,** for example the chain's November revenue of VND 115.8 million.
3. **Separate "what" from "why".** The data show that stationery fell. For the cause you must ask the shop.
4. **Ask in another way.** If the same question in other words gives another result, do not use it yet.

> [!EXAMPLE] Example 5: A smooth answer that is wrong
> **Situation:** Nam asks an AI assistant: "How is Da Nang doing this year?" It answers: "Revenue is down 24% on last year."
>
> **Check:** the full year 2025 is not the right period. January to November: 275.2 in 2025 and 261.3 in 2026, in million VND, down 5.1%.
>
> **Conclusion:** the error is the comparison period, the trap from Lesson 1.1. (The 24% answer is invented for practice.) An analyst's value lies in knowing which number makes no sense.

> [!TIP] Keep a "book of known numbers"
> Write down five numbers confirmed by accounting. Every new formula and AI answer must match at least one. The data page in the Overview has Pine Leaf's list.

> [!WARNING] Do not paste customer data into public AI
> Names, phone numbers and purchase histories are personal data. Use simulated data or aggregated tables. Lesson 6.3 covers the law.

> Source: [Power BI update, December 2026](https://community.fabric.microsoft.com/blog/fbc_pbiupdatesblog/power-bi-december-2026-feature-summary/5452242); [Standalone Copilot retirement, Powerdrill](https://powerdrill.ai/blog/power-bi-standalone-copilot-retirement); [Power BI pricing, Mammoth](https://mammoth.io/blog/power-bi-pricing/)

## Exercises and self-check

1. Name the level: (a) "How many notebooks will sell next week?"; (b) "Why was October low?"; (c) "What did October earn?"; (d) "How many more backpacks should we order?"
2. An item costs 70 for a price of 100. With a 10% cut, by what percent must volume rise to keep the profit?
3. A friend's food shop has 200 orders a day. Does it need big data technology? Answer with the three questions in Lesson 1.2.

> [!NOTE] Answers
> Question 1: (a) predictive, (b) diagnostic, (c) descriptive, (d) prescriptive. Question 2: profit falls from 30 to 20, so 30 / 20 = 1.5, up 50%. Question 3: 200 × 365 = 73,000 orders a year fit on one machine; no need for every second; the user is the owner, once a week. A good spreadsheet is enough.`,"1p7hi2ca9c6":"Collecting, cleaning, arranging and presenting data to decide better",x4kw5tdhod:t,bx4pfhzixf:o,"1drj8tlzv6q":"The five Vs",pqd6c2v9nx:s,"1oinudpjl1q":"Data from many sources, by subject, with history, for analysis",hz5txf7rkp:a,"1i1fpmbtxu3":"An angle for splitting a number: time, place, item",y75m46sh7t:r,"1van8gz1tye":"A fair comparison","27hmpzo9bl5":"Same period, same scope, same method","28bmuqgssji":"Volume needed after a price cut","1fgf7r59cj6":"Old profit per item / new profit per item",n9o8tcl0ob:i,"1kyezigzosf":"Microsoft's charting software","1eu56fixg3f":"A store of all company data","24ng6so7c28":"A way of turning data into better decisions",vqp3ckxgob:h,"2f9bnz1oq":"Software and storage are only tools; the goal is the decision.","1km4ims18uo":"Which V is about how reliable the data are?","1lmlcy7f2qv":"Veracity means truthfulness; Velocity is speed, Variety is kinds, Volume is amount.","14uw2ftgkqk":`"Which shop pulled October's revenue down?" belongs to which level?`,onsxahg6e6:l,"1w4yer6n5ch":"Diagnostic",irbrxy9g77:c,"1v352xu2imy":"Descriptive","2312tklo3s8":"It looks for the source of a change that already happened.","1viylta1sjk":"Why should a two-year report not run directly on the sales system?","2csqrx1hox5":"Because it stores no dates","3pwf030cej":"Because the law forbids it","1d263ziiz8t":"Because only AI can make reports",b5vkqjhczg:d,sd879xq4kb:u,"1e3blvd0ong":'AI answers: "Revenue fell because staff are lazy." Which check matters most?',"12hhdwkomze":"Ask the AI if it is sure","1fl5e1927zl":"Switch to a pie chart","25jrxjvs1g4":"Send the answer to the whole company",fck8c3vmr9:m,"6xr6vc2h4h":"Sales data do not record attitude; this is a guess and needs another source.","2djcfmrkb8o":"The full year 2025 earned VND 1,200 million, of which January to September 850. The first nine months of 2026 earned 935. What is the correct growth?","1gjmk358exs":"Down 22%",wrr7x70869:p,"2byzhbp4cbo":"Up 10%",h5eetyywqu:f,"1712xahloxt":"The same nine months: 935 / 850 = 1.10.","1njh4uhb3e2":"An item sells at 100 and costs 60. The price is cut by 20%. How many times the old volume keeps gross profit the same?","1god9oek4ni":"2 times",ljo8hw91qa:g,"1idq0r47vxe":"1.25 times","10bzttjw66d":"1.5 times",hsk2dqa2fv:w,"273obksrhlo":"A firm collects 60 MB of data a year and meets weekly. What do you advise?","6iayzjxs8s":"Rent a server cluster for Spark","1dv54uawhzx":"Use ordinary tools on one machine and clean the data first","2bpumkoelkb":"Process every second","2f8dqxj914d":"Buy more data to be big enough","1rjc7kfabjf":"60 MB fits on any computer and nobody needs results every second.",xs4zghenrn:y,"1r6deuma3r":`> Lesson question: **why not put every column in one very wide table?**

After this lesson, you can split a wide table into a star, state what one row of the fact table means and handle changes over time *(CLO1, CLO2)*.

## 1. Facts and dimensions

A **fact table** records events: each sale, each delivery. It holds keys pointing to dimensions and numbers you can add. It is long and grows daily. A **dimension table** describes things: products, shops, customers, dates. It is short, wordy, and used to filter and group.

| Table | Type | Rows | Main columns |
| :--- | :--- | ---: | :--- |
| sales | Fact | 19,465 | date, store_id, product_id, customer_id, qty, unit_price, discount |
| products | Dimension | 24 | product_id, product, category, list_price, unit_cost |
| stores | Dimension | 5 | store_id, store, region, channel, opened |
| customers | Dimension | 1,200 | customer_id, city, tier |
| dates | Dimension, you create it | 730 | date, year, quarter, month |

Put the fact table in the middle and the dimensions around it and you see a star. The relationship is always **one** (dimension) to **many** (fact): one product appears in many sales lines.

## 2. Grain: what is one row?

The most important sentence in the design: **"One row is one item on one receipt."** If each row were one shop-day, the table would shrink but could never answer "what sells together?" Choose the finest grain you have; adding up is easy, splitting down is impossible.

> [!EXAMPLE] Example 2: What does one wide table cost?
> **Measured:** with product, category, shop, region, city and customer tier repeated on every line, the file is 1.82 MB. The four separate tables total 0.95 MB, about 52%.
>
> **Renaming an item:** the wide table needs a change on every line that ever sold it; the star needs exactly 1 line in products.
>
> **Conclusion:** the star is smaller and less error-prone, and Power BI is built to run fast on it.

Should products be split again into products and categories? That is a **snowflake**. Microsoft's guidance is usually to keep one combined dimension table: fewer tables, faster filters, columns easier to find.

## 3. When things change

Customer C0003 becomes Gold on 1 July. Which tier does their May revenue belong to? There are two ways:

- **Type 1, overwrite:** keep only the new tier. Simple, but history is rewritten.
- **Type 2, add a version:** add a new row with start and end dates. One customer then has two rows, so a **surrogate key** (1, 2, 3...) replaces the customer code.

That is why Pine Leaf's sales table stores unit_price on each line: it is the price at the time of sale. Multiplying today's list_price back into last year would make old revenue wrong.

> [!TIP] Say aloud "one row is one..."
> If the group does not say the same thing, stop and agree before writing any formula.

> [!WARNING] A common mistake
> Adding up unit prices or percentages. Prices and rates cannot be summed; recalculate from the numerator and denominator. Lesson 5.3 does this with measures.

> Source: [Microsoft Learn: understand star schema for Power BI](https://learn.microsoft.com/power-bi/guidance/star-schema)`,"14kpddtmiu6":`> Lesson question: **the Da Nang shop sends a November file with 75 rows. Why does the system have only 70?**

After this lesson, you can name the three ETL steps, fix six common faults and prove the data are clean by reconciling *(CLO1, CLO2)*.

## 1. The letters E, T, L

| Step | What happens | Question to ask |
| :--- | :--- | :--- |
| **Extract** (take out) | Take data from the source, keep the original | Is it complete, and up to which day? |
| **Transform** (change) | Fix types, names, units; drop extra rows | Where is the rule written? |
| **Load** (put in) | Put into the warehouse or model | Does the total match the source? |

When the warehouse is powerful enough, many teams load first and transform inside it, called **ELT**. The questions stay the same.

## 2. Six faults in one small file

Open \`sales_raw.csv\` (75 rows, November 2026, the Da Nang shop). You will see:

1. **Two TOTAL rows** among the sales.
2. **Three exact duplicates.**
3. **Two date styles:** 2026-11-01 and 01/11/2026.
4. **Four spellings of the shop:** "Da Nang", "da nang", "DN" and "Da Nang" with an extra space.
5. **Two price styles:** 78000 and 35k.
6. **Product names** in capitals or with extra spaces; the discount cell is empty when there is none.

Each fault becomes one line of code. No need to memorize it; read it like a recipe. Lesson 5.1 repeats the job by clicking in Power Query.

\`\`\`python
import pandas as pd
r = pd.read_csv('sales_raw.csv')
print('rows received:', len(r))
r = r[r['shop'] != 'TOTAL'].drop_duplicates()
r['shop'] = 'Da Nang'
r['product'] = r['product'].str.strip().str.capitalize()
r['price'] = r['price'].str.replace('k', '000').astype(int)
r['discount'] = r['discount'].str.rstrip('%').astype(float).fillna(0) / 100
iso = r['date'].str.contains('-')
d1 = pd.to_datetime(r['date'].where(iso), format='%Y-%m-%d')
d2 = pd.to_datetime(r['date'].where(~iso), format='%d/%m/%Y')
r['date'] = d1.fillna(d2)
r['revenue'] = r['qty'] * r['price'] * (1 - r['discount'])
print('rows kept:', len(r))
print('revenue:', int(r['revenue'].sum()))
print('from', r['date'].min().date(), 'to', r['date'].max().date())
\`\`\`

\`\`\`text
rows received: 75
rows kept: 70
revenue: 9776000
from 2026-11-01 to 2026-11-30
\`\`\`

## 3. The date trap

> [!EXAMPLE] Example 3: Is 05/11 the 5th of November or the 11th of May?
> **Situation:** the file has 23 dates in Vietnamese style (day first). A computer set to US style reads the month first.
>
> **Result:** 13 cells give an error because there is no month 13 or above. The other 10 give **no error** and silently become January, March, May, August or December.
>
> **Conclusion:** noisy errors are easy; silent ones are dangerous. After loading, always look at the earliest and latest date.

## 4. Reconciling: proof that the data are clean

> [!EXAMPLE] Example 4: Three numbers that must match
> **Rows:** 75 received, minus 2 TOTAL rows and 3 duplicates, leaves 70.
>
> **Revenue:** VND 9,776,000, exactly Da Nang's November revenue in the sales table.
>
> **Units without cleaning:** adding the qty column directly gives 190, while the right number is 117. That is 62% too high, only because of TOTAL rows and duplicates.

> [!TIP] Keep a cleaning log
> One line per rule: what fault, what fix, how many rows, who agreed. When your boss asks "why is this different from last month?", you have an answer.

> [!WARNING] A common mistake
> Fixing the original file by hand and saving over it. Next month you start again, and nobody knows what you changed. Write rules that the machine can rerun.

> Source: simulated Pine Leaf data; code run on 27 December 2026 with pandas 3.0.`,wzflzk71zp:b,"1fdcwdkzltg":`> Lesson question: **the chain is up 9.9% but Da Nang is down 5.1%. Where, since when and with which goods did it happen?**

After this lesson, you can name and use five OLAP operations to go from the total to the detail *(CLO1, CLO2)*.

## 1. Five operations

| Operation | Meaning | Example |
| :--- | :--- | :--- |
| **Roll-up** (add up) | Go to a higher level | Shops into regions |
| **Drill-down** (go deeper) | Go to a finer level | Year to month |
| **Slice** (one cut) | Keep one value of one dimension | Da Nang only |
| **Dice** (several cuts) | Keep parts of several dimensions | Da Nang, July to November |
| **Pivot** (turn) | Swap rows and columns | One column per year |

## 2. The search

**Step 1, roll up by region.** An empty store cell means the region's total; the last row is the chain. Unit: thousand VND, 2026.

\`\`\`sql
SELECT region, store, round(sum(revenue)) AS revenue
FROM fact WHERE year(date) = 2026
GROUP BY ROLLUP (region, store)
ORDER BY region NULLS LAST, store NULLS LAST
\`\`\`

\`\`\`text
 region   store revenue
Central Da Nang  261309
Central          261309
 Online  Online  419458
 Online          419458
  South Can Tho  195000
  South Sai Gon  384178
  South Thu Duc  263628
  South          842806
                1523573
\`\`\`

**Step 2, dice and pivot.** Da Nang only, July to November, one column per year.

\`\`\`sql
SELECT category,
  round(sum(revenue) FILTER (year(date) = 2025)) AS y2025,
  round(sum(revenue) FILTER (year(date) = 2026)) AS y2026
FROM fact
WHERE store = 'Da Nang' AND month(date) BETWEEN 7 AND 11
GROUP BY category ORDER BY category
\`\`\`

\`\`\`text
  category y2025 y2026
     Books 30090 33297
Stationery 44238 15757
 Textbooks 28768 25532
      Toys 21572 27112
\`\`\`

**Step 3, drill down to each item** in stationery.

\`\`\`sql
SELECT product,
  round(sum(revenue) FILTER (year(date) = 2025)) AS y2025,
  round(sum(revenue) FILTER (year(date) = 2026)) AS y2026
FROM fact
WHERE store = 'Da Nang' AND category = 'Stationery'
  AND month(date) BETWEEN 7 AND 11
GROUP BY product ORDER BY y2025 DESC
\`\`\`

\`\`\`text
        product y2025 y2026
     Calculator 14616  6168
       Backpack  8640  3456
      Desk lamp  6943  2027
       Notebook  5343  1894
  Color pencils  4108   857
   Ball pen box  2297   671
Highlighter set  2291   684
\`\`\`

> [!EXAMPLE] Example 6: Read the results like a detective
> **Five-month total:** from VND 124.7 million to 101.7 million, down 18.4%.
>
> **Stationery alone:** from 44.2 to 15.8, a fall of VND 28.4 million, more than the whole fall of 23.0.
>
> **The rest:** from 80.5 to 85.9, up 6.7%.
>
> **Conclusion:** Da Nang is not "getting weak". One category collapsed from July, and every item in it fell. That points to a common cause such as a new rival, a moved shelf or missing stock, not one outdated item.

> [!TIP] Change one thing at each step
> If you change shop, month and category at once, you cannot tell what moved the number. Write down each step so that others can repeat it.

> [!WARNING] A common mistake
> Drilling down until only a few orders remain and then concluding. Highlighter sets falling from VND 2.3 to 0.7 million is a few dozen boxes; alone it may be chance, while seven items falling together is convincing.

> Source: SQL run with DuckDB 2.0 on the simulated Pine Leaf data.`,"2dgn580mp5":`> Lesson question: **how can a reader see which month and which shop is unusual in five seconds?**

After this lesson, you can choose a display for data with two to four dimensions and read a heat map *(CLO1, CLO3)*.

## 1. What does the eye notice first?

Classic experiments by Cleveland and McGill (1984) found that people compare **positions on a common scale** most accurately, then lengths, with angles and areas worse. Light and dark color only shows "high or low", not the figure. So assign each data dimension in order of importance:

1. Most important: position (horizontal, vertical axis).
2. Second: color, five at most.
3. Third: split into small panels with the same axes.
4. The rest: let readers click (slicers).

## 2. Heat map: two dimensions and one number

Revenue by month and place, June to November 2026, million VND. In Power BI you color cells by value; here use a pen: shade 40 and above, leave below 20 white.

| Month | Sai Gon | Thu Duc | Da Nang | Can Tho | Online |
| :---: | ---: | ---: | ---: | ---: | ---: |
| 6 | 33.4 | 21.9 | 30.8 | 25.4 | 39.1 |
| 7 | 24.7 | 19.3 | 24.2 | 19.4 | 43.2 |
| 8 | 47.7 | 36.3 | 29.6 | 25.0 | 42.4 |
| 9 | 33.2 | 26.7 | 22.1 | 20.2 | 47.8 |
| 10 | 31.1 | 15.6 | 16.0 | 22.5 | 27.2 |
| 11 | 25.3 | 23.1 | 9.8 | 10.8 | 46.8 |

> [!EXAMPLE] Example 7: The first five seconds
> **At once:** the Online column is dark almost throughout; the August row is dark because of back-to-school; the Da Nang column fades from top to bottom.
>
> **Check with numbers:** Da Nang falls from 30.8 to 9.8, to 32%. Can Tho is low in November too (10.8), so Da Nang may not be the only problem.
>
> **Conclusion:** color shows where to look; the number says how much. A good heat map has both.

## 3. Small multiples and an index of 100

Five lines for five places on one chart are a tangle. **Small multiples** draw five small charts with the same axes side by side. The eye only compares shapes.

When places differ in size, use an **index of 100**: set a base month to 100. With June as the base, November is 46.8 / 39.1 × 100 = 120 for Online, 25.3 / 33.4 × 100 = 76 for Sai Gon and 32 for Da Nang.

> [!TIP] Three dimensions are enough for one chart
> For a fourth, make two charts or add a filter. Readers understand two simple charts faster than one clever chart.

> [!WARNING] A common mistake
> Using 3D columns to "see three dimensions". Front columns hide the back ones, and perspective makes near columns look taller. Use a heat map.

> Source: [Summary of research on reading charts accurately (a vendor's page; we have not read the original papers)](https://www.pie-chart-generator.com/data-visualization-statistics)

## Exercises and self-check

1. OLTP or OLAP: (a) a cashier scans a book; (b) comparing August revenue over three years; (c) a customer changes address; (d) finding the most profitable category by region?
2. Name the operation: (a) from quarter to month; (b) keep only the online channel; (c) from city to region; (d) swap rows and columns.
3. A file has 520 rows, including 12 TOTAL rows and 8 duplicates. After cleaning, the system shows 505 rows. What do you do?

> [!NOTE] Answers
> Question 1: (a) OLTP, (b) OLAP, (c) OLTP, (d) OLAP. Question 2: (a) drill-down, (b) slice, (c) roll-up, (d) pivot. Question 3: 500 rows should remain, so 5 are extra. Do not load yet; find those 5, often duplicates differing by a space or a TOTAL row spelled another way.`,"1kcylln6503":"Fact table","1fxxay50kys":"Records events, with keys and numbers to add, very long",lei8u9ihnd:v,"1pt00rgl3r":"Describes things, used to filter and group, short","1k89jj863xd":"Grain",woslg4zrmf:k,"1vo70r6mp97":"Surrogate key","19o5aojcc5s":"A made-up number, needed when one thing has several versions","1s31kscmk88":"Extract, transform, load",tgqood8tut:A,"1c5vljugw37":"Comparing row counts and totals after loading with the source","13z0i4wdvk8":"Handling single transactions: adding, changing, deleting a few rows","2fapqipjzen":"Analyzing many rows along many dimensions","1hjgk3f13hk":"Slice and dice","1hy5z75ft7h":"Keep one value of one dimension; keep parts of several","1q3r7khhn40":"Column storage","26sv056q34w":"Each column kept apart: fast totals, good compression","2633fve4dn8":"Which is a fact table?","23fahq33fq2":"A list of 24 products",hddo3srnw4:T,"283v5i1jnti":"Each line of sales receipts","1avocgkg2n5":"A table of days in the year",lho6tpkbtl:x,"25ohiqgwkqp":"A customer pays and the system takes one item off stock. What kind of processing is it?",y1395xptvd:D,"1fs4v975nsc":"From revenue by year you open it by month. What is this operation?",qozye67jsa:L,"1nzjklt60y1":"Drill-down","20mql6p8oxr":"Pivot",vp5y1kzyak:S,"1uloaeyyfpi":"It goes from a coarse level to a finer one in the same dimension.","27bm75kmv43":"Why should the sales table store the price on each line?","1llm25li8fd":"To make the file bigger","1o4ebz3brtn":"Because products may not hold prices","70in75y12j":"To drop the date table","1rkpx9xoi6a":"To keep the price at the time of sale when the price list changes",f4r62yfsok:C,"1tzqt7uh8pe":"A computer set to US dates reads 03/11/2026 (written the Vietnamese way). What happens?",l0pndx13ni:N,"1tyx3c8xd00":"It drops the row","2ew6uxgi9s":"It gets it right",u9y914vdt0:I,v7gptvhepv:P,"2erl64eebbs":"A file has 240 rows, including 6 TOTAL rows and 9 duplicates. How many should remain?","1ivdw4drc2y":"240 - 6 - 9 = 225.","1385o4cdkb7":"A table has 1 million rows and 20 columns. A question needs 2 columns. What share of the data does column storage read, compared with row storage?","28vv8lrc5l4":"2 / 20 = 10%, before the gain from compression.","16xhtj3nbwr":"A shop's revenue fell by VND 20 million. Toys alone fell by 26 million. Which conclusion is right?",f2g5192d9:q,"1gxr965y9oc":"The other categories together rose by VND 6 million","1u19jrcwm5h":"Every category fell","13x8x5u0u25":"Toys have nothing to do with it",hz2zptwkgu:O,"750sdptjwy":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, suggest discussion questions and check spelling. The figures, summary tables and judgments must be your own, from the data. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 4 to 5, weeks 1 and 2. Prepare and discuss in class the topic **"What do the numbers say, and who needs to hear it?"** with the Pine Leaf data *(CLO1, CLO3, CLO4)*:

1. **Choose one decision maker** (Ha, a shop manager or the online lead) and write one decision question with the form in Lesson 1.1.
2. **Draw the star schema** on paper for the data you need: fact table, dimensions, keys and what one row means.
3. **Do three OLAP operations** with a PivotTable, SQL or Power BI. Take a picture of each step and note what it added.
4. **Check three numbers** against the known numbers on the data page before you conclude.
5. **A 20-minute class discussion:** 8 minutes on your finding, 12 minutes of answers. The listening group must offer at least one other explanation and one risk in using customer data.

**What to submit:** a file of 3 to 5 pages with the question, the star schema, three OLAP steps, a task list, and the questions received with your answers. If you study alone, do parts 1 to 4 and write two other explanations yourself.

> [!TIP] Do not repeat the Da Nang story
> Lesson 2.5 has already walked that road. The data hold other stories: online grows fast with thin margins, Can Tho is up 18.4%, textbooks sell well but earn little, weekends are busier than weekdays.

> [!WARNING] Claiming a cause when you have only a number
> The data are simulated and cover sales only. Write "possibly because… to be checked by…" instead of "because…".`,"1183cvfshej":"Attitude and participation (CLO4)","1idgquyud9d":"Active, on time, clear division of work, respect for data and other views.","13xlvjxlk4c":"Discussion skills (CLO3)","1wbl0d5jkjp":"Clear talk, listening, questions and answers with numbers; everyone speaks.","1hnl7cczg7w":"Quality of ideas (CLO1)",gja801vwxn:E,"117g39vkvx0":`> Lesson question: **a report shows which customers have left. Can we know in advance?**

After this lesson, you can list the six CRISP-DM steps and frame a mining problem with a measurable business goal *(CLO1, CLO2)*.

## 1. Reports answer, mining discovers

With OLAP you must already know which dimension to look at. **Data mining** lets the machine find patterns you have not thought of: which mix of signs comes before a customer leaves, which items share a basket. It stands on statistics, machine learning and business knowledge; without the third leg the other two fall.

## 2. Six steps

| Step | Question | At Pine Leaf Books |
| :--- | :--- | :--- |
| 1. Business understanding | Who will do what with the result? | Send vouchers to customers about to leave |
| 2. Data understanding | What is there, missing, skewed? | 1,200 card holders, 26.5% left |
| 3. Data preparation | Which columns are usable, after what fixes? | Six columns known before a customer leaves |
| 4. Modeling | Which algorithm, how simple? | Decision tree, SVM, regression |
| 5. Evaluation | Is it better than what we do now? | Against sending to everyone |
| 6. Deployment | Who reruns it, when is it reviewed? | A monthly list in Power BI |

The arrows do not only go forward. When step 5 shows nonsense, you often return to step 1 because the question was wrong.

> [!EXAMPLE] Example 1: From a vague wish to a workable problem
> **Ha says:** "Use AI to keep our customers."
>
> **Nam rewrites:** "On the 1st of each month, score every card holder's risk of leaving in the next 6 months, to send a VND 30,000 voucher to the high-risk group, so that the profit kept exceeds the voucher cost."
>
> **Conclusion:** the new sentence has a time, a target group, an action and a measure. If one is missing, do not start.

> [!TIP] Try ten customers by hand
> Print ten rows, guess who will leave and write why. If an experienced person can guess nothing from the columns, a machine will struggle too.

> [!WARNING] A common mistake
> Starting from the algorithm: "I want to use deep learning." The algorithm is step 4. In practice steps 2 and 3 usually take the most time.

> Source: CRISP-DM is a common industry process; the customer data are simulated.`,"2f54fbcxptx":`> Lesson question: **what does it mean for a machine to "learn", and from what?**

After this lesson, you can tell three kinds of machine learning apart and choose the right one for a business question *(CLO1, CLO2)*.

## 1. Learning means drawing rules from examples

In ordinary programming people write rules and the machine follows. In **machine learning** people give examples with answers and the machine finds the rules. You do not write "away over 72 days with a complaint is risky"; you give 900 past customers and the machine finds the 72. The result is a **model**: a formula or set of rules usable on new customers.

## 2. Three kinds of learning

| Kind | Data with answers? | Question | Algorithms here |
| :--- | :---: | :--- | :--- |
| Supervised, classification | Yes, a label | Will this customer leave or stay? | kNN, decision tree, SVM, CNN |
| Supervised, regression | Yes, a number | How much next month? | Linear regression |
| Unsupervised | No | How many kinds of customers? | K-means, association rules |
| Reinforcement | Only rewards and penalties | Which action to try next? | Not covered here |

**Deep learning** is not a fourth kind. It is a family of algorithms using many-layered neural networks, usable in all three kinds.

> [!EXAMPLE] Example 2: Two questions to choose
> **Question 1:** is there an answer column in past data? If not, unsupervised.
>
> **Question 2:** is the answer a label or a number? A label means classification, a number means regression.
>
> **Apply:** "Who will leave?" has the churned column (0 or 1), so classification. "How much will they spend?" is regression. "Group customers for service" is unsupervised.
>
> **Conclusion:** one customer table can feed three different problems. The question picks the algorithm, not the other way round.

## 3. The common flow of supervised learning

1. Choose the answer column and the features known **before** the moment of prediction.
2. Split the data: part to learn, part to test.
3. Let the model learn on the first part.
4. Score it on the second part, against the simplest method.
5. Use it, monitor it, and retrain when the market changes.

> [!TIP] Start with an algorithm you can explain
> A three-level decision tree fits on paper and shop staff can comment on it. Move to a complex model only if it is clearly better on the test part.

> [!WARNING] A common mistake
> Using a column that exists only after the event, such as "reason for closing the card", to predict leaving. The model scores nearly perfectly in tests and is useless in real life. This is **data leakage**.

> Source: [scikit-learn guide: supervised learning](https://scikit-learn.org/stable/supervised_learning.html)`,"199ekn1o59i":`> Lesson question: **same algorithm, same customers: why does the score rise just by changing the units?**

After this lesson, you can handle four common data problems before machine learning and say why scaling matters *(CLO1, CLO2)*.

## 1. Four jobs

| Problem | What to do | Do not forget |
| :--- | :--- | :--- |
| Missing cells | Fill with the median, add a "was missing" column, or drop the row | Why is it missing? It may be a signal |
| Odd values | Check the source first, then cap or drop | A big wholesale buyer is not an error |
| Text columns | One 0 or 1 column for each kind | Do not set Da Nang = 2, Can Tho = 3 |
| Different scales | Subtract the mean, divide by the standard deviation | Calculate on the learning part, apply to the test part |

## 2. Why use a common scale?

In the customer table \`spend\` runs from 0 to 5,055 (thousand VND) while \`complaints\` runs only from 0 to 3. A distance-based algorithm such as kNN thinks a gap of 100 thousand VND matters more than 3 complaints, although the opposite is true.

> [!EXAMPLE] Example 3: Scaling by hand
> **Data:** visits have mean 5.5 and standard deviation 4.6; days away have mean 50 and standard deviation 53.
>
> **One customer:** 1 visit, 130 days away. Visits: (1 - 5.5) / 4.6 = -0.98. Days away: (130 - 50) / 53 = 1.51.
>
> **Conclusion:** both numbers now speak one language: this customer visits almost 1 standard deviation less than average and has been away 1.5 standard deviations longer.

Now a real test: kNN with 5 neighbors, before and after scaling. The two numbers are accuracy on the learning part and on the test part.

\`\`\`python
import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.neighbors import KNeighborsClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
c = pd.read_csv('customers.csv')
cols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']
Xa, Xb, ya, yb = train_test_split(c[cols], c['churned'], test_size=0.25,
                                  random_state=1, stratify=c['churned'])
raw = KNeighborsClassifier(5).fit(Xa, ya)
scaled = make_pipeline(StandardScaler(), KNeighborsClassifier(5)).fit(Xa, ya)
print('raw   ', round(raw.score(Xa, ya), 3), round(raw.score(Xb, yb), 3))
print('scaled', round(scaled.score(Xa, ya), 3), round(scaled.score(Xb, yb), 3))
\`\`\`

\`\`\`text
raw    0.858 0.803
scaled 0.878 0.853
\`\`\`

On the 300 test customers accuracy rises from 80.3% to 85.3%, 15 more right guesses, with the same algorithm. \`make_pipeline\` keeps the right order: it works out the mean on the learning part and then applies it to the test part.

> [!TIP] Look at a summary table first
> \`c.describe()\` gives the minimum, maximum and mean of every column. An age of 220, a negative price or a column of zeros shows at once.

> [!WARNING] A common mistake
> Scaling the whole table and then splitting. Information from the test part has slipped into the learning part, and the score looks better than the truth.

> Source: [scikit-learn guide: preprocessing data](https://scikit-learn.org/stable/modules/preprocessing.html)`,"28zjjzjtelm":`> Lesson question: **a model is 99.7% right on past customers. Should you trust it?**

After this lesson, you can split data properly, recognize overfitting and compare a model with the simplest baseline *(CLO1, CLO2)*.

## 1. The learning part and the test part

A teacher does not set an exam with the exact questions solved in class. Machine learning is the same: put part of the data aside (often 20 to 30%) and open it only for grading. Three common ways:

- **Random with the same proportions:** the test part also has about 26.5% leavers, like the whole.
- **By time:** learn on the past, test on later months. Required when forecasting revenue.
- **5-fold cross-validation:** cut into five parts, let each be the test in turn, and average the five scores.

## 2. Baseline: the smart lazy guess

> [!EXAMPLE] Example 4: 73.3% and useless
> **Data:** the test part has 300 customers: 80 left and 220 stayed.
>
> **The lazy method:** guess "everyone stays". Right 220 / 300 = 73.3%.
>
> **However:** it finds none of the 80 people you need to keep.
>
> **Conclusion:** always report this baseline beside the model's score. "85%" only means something if the listener knows that lazy guessing gives 73%.

## 3. Overfitting

**Overfitting** is when a model memorizes examples instead of learning the pattern. Let a decision tree grow and watch the two scores:

\`\`\`python
import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.tree import DecisionTreeClassifier
c = pd.read_csv('customers.csv')
cols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']
Xa, Xb, ya, yb = train_test_split(c[cols], c['churned'], test_size=0.25,
                                  random_state=1, stratify=c['churned'])
print('depth  leaves  learn  test')
for depth in (1, 3, 6, None):
    t = DecisionTreeClassifier(max_depth=depth, random_state=0).fit(Xa, ya)
    print(f'{str(depth):5} {t.get_n_leaves():7} {t.score(Xa, ya):6.3f} {t.score(Xb, yb):5.3f}')
\`\`\`

\`\`\`text
depth  leaves  learn  test
1           2  0.831 0.837
3           8  0.847 0.830
6          43  0.896 0.823
None      155  0.997 0.787
\`\`\`

The unlimited tree knows 99.7% of the learning part by heart but gets only 78.7% on the test, worse than the one-level tree. The gap between the columns is the sign of overfitting. With 300 customers, differences under about 2 to 3 percentage points mean little.

> [!TIP] Choose a model like a shirt
> The right fit is best. When two models tie on the test part, take the simpler: easier to explain and fix, less likely to break when the market changes.

> [!WARNING] A common mistake
> Trying 50 models on the same test part and boasting of the best. The test part has become a learning part. Choose with cross-validation and open the test part once, at the end.

> Source: [scikit-learn guide: cross-validation](https://scikit-learn.org/stable/modules/cross_validation.html)`,"16ll466ls2h":`> Lesson question: **if a customer buys a math textbook, what should stand next to the counter?**

After this lesson, you can work through kNN once, read K-means group profiles and calculate the three measures of a rule *(CLO1, CLO2)*.

## 1. kNN: you are like those near you

**k-nearest neighbors (kNN)** finds the k past customers most like the new one and follows the majority. There is no learning step: it only remembers and compares.

> [!EXAMPLE] Example 5: Five neighbors vote
> **New customer (scaled):** visits -1, days away 1.5.
>
> **Nearest neighbor:** A is at (-0.7; 1.9). The distance is the square root of 0.3 × 0.3 + 0.4 × 0.4 = 0.25, that is 0.5.
>
> **The vote:** of the 5 nearest, 4 left and 1 stayed. Prediction: will leave, with an estimated probability of 4 / 5 = 80%.
>
> **Conclusion:** a small k lets one odd person lead you; a huge k makes everyone average. For these data k around 15 works well.

## 2. K-means: groups without answers

**K-means** places k centers, assigns each customer to the nearest, moves each center to its group's mean, and repeats until stable. Run on three scaled columns:

\`\`\`python
import pandas as pd
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler
c = pd.read_csv('customers.csv')
cols = ['visits', 'spend', 'recency']
Z = StandardScaler().fit_transform(c[cols])
c['group'] = KMeans(3, n_init=10, random_state=0).fit_predict(Z)
print(c.groupby('group').agg(customers=('visits', 'size'), visits=('visits', 'mean'),
      spend=('spend', 'mean'), days_away=('recency', 'mean'),
      left=('churned', 'mean')).round(2))
\`\`\`

\`\`\`text
       customers  visits    spend  days_away  left
group                                             
0            693    4.29   517.63      30.25  0.18
1            269   12.18  1772.65      18.38  0.06
2            238    1.66   199.97     143.23  0.74
\`\`\`

The groups are easy to name: **regulars** (269 people, 12 visits, only 6% left), **occasional customers** (693) and **cooling customers** (238, away 143 days, 74% left). The \`left\` column was not given to the machine; it is only used to check.

## 3. Association rules: what goes together

> [!EXAMPLE] Example 6: Math textbook and notebook
> **Count receipts:** 11,925 receipts; 994 with the math textbook; 1,404 with notebooks; 438 with both.
>
> **Support:** 438 / 11,925 = 3.7%.
>
> **Confidence:** 438 / 994 = 44%: of 100 buyers of the math book, 44 buy notebooks.
>
> **Lift:** normally 1,404 / 11,925 = 11.8% of receipts have notebooks. 44.1 / 11.8 = 3.7 times.
>
> **Conclusion:** put notebooks beside the math book. For novels and comics the lift is only 0.61, so they rather replace each other; placing them together does not help.

> [!TIP] Read lift first, confidence second
> Confidence may be high only because everybody buys the second item. A lift near 1 means no link worth mentioning.

> [!WARNING] A common mistake
> Naming groups as you like and believing them. K-means always returns exactly k groups, even if there are none. Check with a column you did not use, as we just did.

> Source: [scikit-learn guide: nearest neighbors](https://scikit-learn.org/stable/modules/neighbors.html)`,"1gsiu4vs0zo":`> Lesson question: **deep learning recognizes faces and translates languages. Does it also predict leaving customers better?**

After this lesson, you can calculate the output of one neuron and decide when deep learning is worth using *(CLO1, CLO2, CLO4)*.

## 1. One neuron: a weighted sum, then a decision

> [!EXAMPLE] Example 7: One neuron by hand
> **Inputs (scaled):** days away 1.5; complaints 0.5.
>
> **Weights:** 1.4 and 1.0; bias -1.6.
>
> **Sum:** 1.5 × 1.4 + 0.5 × 1.0 - 1.6 = 1.0.
>
> **Activation:** the sigmoid squeezes the result between 0 and 1: at 1.0 it gives 0.73, read as "73% risk".
>
> **Conclusion:** a neuron is only a weighted sum. "Learning" is adjusting the weights little by little to make fewer mistakes.

Put neurons side by side to form a **layer** and stack layers to get a **deep network**. Early layers catch simple signs; later ones combine them into richer ideas: strokes, then eyes, then faces.

## 2. A test on the bookshop data

\`\`\`python
import pandas as pd
from sklearn.metrics import roc_auc_score
from sklearn.model_selection import train_test_split
from sklearn.neighbors import KNeighborsClassifier
from sklearn.neural_network import MLPClassifier
from sklearn.pipeline import make_pipeline
from sklearn.preprocessing import StandardScaler
from sklearn.tree import DecisionTreeClassifier
c = pd.read_csv('customers.csv')
cols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']
Xa, Xb, ya, yb = train_test_split(c[cols], c['churned'], test_size=0.25,
                                  random_state=1, stratify=c['churned'])
models = {
    'tree, depth 3': DecisionTreeClassifier(max_depth=3, random_state=0),
    'kNN, k = 15': make_pipeline(StandardScaler(), KNeighborsClassifier(15)),
    'network 16-8': make_pipeline(StandardScaler(),
        MLPClassifier((16, 8), max_iter=2000, random_state=0))}
for name, m in models.items():
    m.fit(Xa, ya)
    auc = roc_auc_score(yb, m.predict_proba(Xb)[:, 1])
    print(f'{name:14} accuracy {m.score(Xb, yb):.3f}  AUC {auc:.3f}')
\`\`\`

\`\`\`text
tree, depth 3  accuracy 0.830  AUC 0.857
kNN, k = 15    accuracy 0.857  AUC 0.892
network 16-8   accuracy 0.867  AUC 0.895
\`\`\`

**AUC** is the chance that the model ranks a leaving customer above a staying one; 0.5 is a coin toss, 1 is perfect. The network ties with kNN, and the three-level tree is a little behind but fits on paper. With 1,200 rows and six columns deep learning has no clear advantage.

## 3. When is it worth it?

| Use deep learning | Not yet |
| :--- | :--- |
| Images, speech, long text | Tables with a few thousand rows |
| A ready-made model can be reused | Every decision must be explained |
| A small gain is worth a lot of money | Nobody will monitor it afterwards |

> [!TIP] Rent before you build
> To read receipts from photos or the mood of comments, first try a ready-made service or model on 100 of your own samples. Most firms never need to train from scratch.

> [!WARNING] A common mistake
> Choosing a hard-to-explain model for decisions that affect people, such as loans or dismissals. If you cannot answer "why was I refused?", do not use it.

> Source: [scikit-learn guide: supervised neural networks](https://scikit-learn.org/stable/modules/neural_networks_supervised.html)

## Exercises and self-check

1. Classification, regression or unsupervised: (a) guess next week's notebook sales; (b) group similar shops; (c) guess whether an order will be returned?
2. 2,000 receipts; 200 with coffee, 500 with cake, 100 with both. Find the confidence and lift of "coffee then cake".
3. A model is 98% right on the learning part, 71% on the test, while the lazy guess gives 73%. What do you conclude and do next?

> [!NOTE] Answers
> Question 1: (a) regression, (b) unsupervised, (c) classification. Question 2: confidence 100 / 200 = 50%; normally 500 / 2,000 = 25% of receipts have cake; lift 50 / 25 = 2. Question 3: heavy overfitting and worse than the lazy guess. Simplify, review the features, cross-validate; do not use it yet.`,"1u7d4yftbn3":"Business understanding, data understanding, preparation, modeling, evaluation, deployment","1wsnf8do62":"Supervised learning","23orisdc6nw":"Learning from examples with answers: labels (classification) or numbers (regression)","1r2cb3hoj1q":"Unsupervised learning",lmzpzsulhl:R,"28aeghe0oxg":"Data leakage",u0b1of7v5l:W,fttqnefgph:M,"1zfpqdqp1vn":"High score on the learning part, much lower on the test","624k3u66pm":"Baseline","23vi5etkz22":"The simplest method, such as always guessing the largest class","5wlvoquxue":"Scaling","2c6vcy83eiw":"(value - mean) / standard deviation","16edg65hn5w":"Lift","2emapamhod4":"Confidence divided by the normal rate; above 1 means they go together","2235eyr1zry":'The chance of ranking a "yes" above a "no"; 0.5 is a coin toss',jp6gzl4mi1:B,"29y9ir78hai":"Choose an algorithm","1l2plg0iwfp":"Clean the data",o4dolzjeaw:z,"1gkh0qtidq":"Draw charts","2tu59a2hva":"Without knowing who uses the result and how, later steps have no direction.","6m8rsy603c":"Grouping customers without answers is which kind of learning?","7lv3dal6ps":"Unsupervised","22n6zd1zki":"Regression","1i0z986k5np":"Classification","25gjvrn4olu":"Reinforcement","7p1556fq4m":"There is no answer column, so the machine finds structure itself.",ed6gmyxaft:V,"2aob0wrel31":"Visits last year","4vcu061qr":"Date the card was cancelled","42rrh04yyt":"Complaints up to today","1szv87x2fs5":"City","28jtp0mqlm7":"The cancellation date exists only after the customer has left.","2dicntb0den":"99% on the learning part, 74% on the test. What does it show?","7sfzot0uyn":"The model is too simple","22klc6t73wk":"Perfect data","1qg4y451lt7":"More charts are needed",fi4tw1nsie:j,"21jaaq7m7a0":"The large gap shows memorizing instead of learning the pattern.",hqh5w2if7g:_,"1k7c9996ojl":"So that it runs on phones","23yx4ghd82z":"Because machines cannot read large numbers","3gx28zvfey":"To hide customer data","245z9cifbsj":"Because a column with large units dominates the distance","1hnlvmz6v33":"kNN measures distance; a few hundred thousand dong would drown a few complaints.",jlfi5zqm63:F,"219lbpg9gii":"450 / 500 = 90%, but it finds nobody to keep.","2fbezlyj7de":'1,000 receipts: 100 with pens, 200 with notebooks, 60 with both. What is the lift of "pen then notebook"?',v856p9acr8:"0.6",t8l1pvf92y:"0.3","1x30nz5mzjt":"Confidence 60 / 100 = 60%; normally 200 / 1,000 = 20%; 60 / 20 = 3.","1tjqgo6lc45":"A network is 86.7% right and a three-level tree 83% on 300 customers. The shop manager must understand each case. What is a sensible choice?",z3o3kycftg:U,"97u52606yf":"The tree, stating that about 11 right guesses were traded away","18dga280x3z":"Drop both",sb0py9zunr:G,"2ftvtow10xa":"3.7% of 300 is about 11 customers. In return, users understand and can improve the model.","2djo2suptei":`> Lesson question: **one machine needs over an hour to read 1 TB. How do you get a result in minutes?**

After this lesson, you can explain how Spark divides work, read a short PySpark program and know when Spark is not needed *(CLO1, CLO2)*.

## 1. Divide to read

**Apache Spark** is an open-source tool that processes data on many machines at once. The latest version when this was written is 4.3.0, released on 30 October 2026. Think of counting books in a ten-floor library: one person takes a day; ten people, one floor each, take under two hours, plus a few minutes to add ten numbers.

| Role | In the library | In Spark |
| :--- | :--- | :--- |
| **Driver** | The person who assigns and adds up | Your main program |
| **Executor** | The people counting floors | Processes on the machines |
| **Partition** | One floor of books | One piece of the data |
| **Shuffle** | Moving books between floors | Exchanging data between machines, the slowest step |

> [!EXAMPLE] Example 1: How many machines are enough?
> **One machine:** 1 TB is 1,000,000 MB; at 200 MB a second it takes 5,000 seconds, about 83 minutes.
>
> **50 machines:** 5,000 / 50 = 100 seconds, plus say 40 seconds to assign and collect: 140 seconds.
>
> **For a 1 MB file:** reading takes 0.005 seconds, but starting up and assigning still cost time. One machine wins easily.
>
> **Conclusion:** Spark pays when reading time is far greater than coordination time.

## 2. The same OLAP question in Spark

The code below runs on a personal computer (\`local[2]\` means 2 cores). To run on 50 machines you change where it runs; the rest stays the same.

\`\`\`python
from pyspark.sql import SparkSession
spark = SparkSession.builder.master('local[2]').getOrCreate()
for name in ('sales', 'products', 'stores'):
    t = spark.read.csv(name + '.csv', header=True, inferSchema=True)
    t.createOrReplaceTempView(name)
result = spark.sql('''
    SELECT region, store,
           CAST(ROUND(SUM(qty * unit_price * (1 - discount))) AS INT) AS revenue
    FROM sales JOIN stores USING (store_id)
    WHERE YEAR(date) = 2026
    GROUP BY ROLLUP (region, store)
    ORDER BY region NULLS LAST, store NULLS LAST''')
result.show()
\`\`\`

\`\`\`text
+-------+-------+-------+
| region|  store|revenue|
+-------+-------+-------+
|Central|Da Nang| 261309|
|Central|   NULL| 261309|
| Online| Online| 419458|
| Online|   NULL| 419458|
|  South|Can Tho| 195000|
|  South|Sai Gon| 384178|
|  South|Thu Duc| 263628|
|  South|   NULL| 842805|
|   NULL|   NULL|1523573|
+-------+-------+-------+
\`\`\`

The result matches Lesson 2.5 (\`NULL\` marks totals; the South total differs by 1 because of rounding). One interesting point: Spark calculates nothing until \`show()\`. It is **lazy**: it notes the plan, tidies it, reads only the needed columns, and then runs.

> [!TIP] Filter first, join later
> The sooner you drop rows and columns, the less data travel between machines. Spark does some of this itself, but a tidy query still helps.

> [!WARNING] A common mistake
> Calling \`toPandas()\` or \`collect()\` on a billion rows. Everything pours onto one machine and the program crashes. Aggregate first and bring back only the small table.

> Source: [Spark 4.3 documentation: cluster mode overview](https://spark.apache.org/docs/latest/cluster-overview.html); [Spark in 2026, Databricks](https://answers.databricks.com/apache-spark-2026)`,erl1kdfevh:H,"19pk33wif5f":`> Lesson question: **countless lines separate two customer groups. Which one deserves your trust?**

After this lesson, you can explain the widest-margin idea, calculate an SVM score for one customer and read the weights *(CLO1, CLO2)*.

## 1. The widest road

Picture two villages and a road you must build between them. A road hugging one village puts a new, slightly misplaced house on the wrong side. A **support vector machine (SVM)** chooses the **widest** possible road. The houses at the very edge are the **support vectors**: only they fix the road's position; moving distant houses changes nothing.

In real life the villages mix. The SVM then lets a few houses stand on the wrong side and charges a penalty for each. Spark's \`regParam\` controls this: the larger it is, the wider the road and the more forgiving.

> [!EXAMPLE] Example 3: Which side is this customer on?
> **Learned formula (cut to three columns):** score = 0.92 × days away + 0.58 × complaints - 0.25 × spending - 1.01, with scaled columns.
>
> **Customer A:** away 1.5; complaints 1.0; spending -0.8. Score = 1.38 + 0.58 + 0.20 - 1.01 = 1.15, above 0: will leave.
>
> **Customer B:** away 0.5; complaints 0; spending 1.0. Score = 0.46 - 0.25 - 1.01 = -0.80: will stay.
>
> **Conclusion:** the sign tells the side, the size how far from the road. The score is not a probability.

## 2. Run it in Spark

\`\`\`python
from pyspark.sql import SparkSession
from pyspark.ml import Pipeline
from pyspark.ml.classification import LinearSVC
from pyspark.ml.evaluation import BinaryClassificationEvaluator
from pyspark.ml.feature import StandardScaler, VectorAssembler
spark = SparkSession.builder.master('local[2]').getOrCreate()
c = spark.read.csv('customers.csv', header=True, inferSchema=True)
cols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']
train, test = c.randomSplit([0.75, 0.25], seed=7)
steps = [VectorAssembler(inputCols=cols, outputCol='raw'),
         StandardScaler(inputCol='raw', outputCol='features', withMean=True),
         LinearSVC(labelCol='churned', regParam=0.01)]
model = Pipeline(stages=steps).fit(train)
for name, w in zip(cols, model.stages[-1].coefficients):
    print(f'{name:12} {w:6.2f}')
result = model.transform(test)
result.groupBy('churned', 'prediction').count().orderBy('churned', 'prediction').show()
print('AUC', round(BinaryClassificationEvaluator(labelCol='churned').evaluate(result), 3))
\`\`\`

\`\`\`text
uses_app      -0.12
visits        -0.19
spend         -0.25
recency        0.92
complaints     0.58
late_orders    0.21
+-------+----------+-----+
|churned|prediction|count|
+-------+----------+-----+
|      0|       0.0|  231|
|      0|       1.0|   14|
|      1|       0.0|   27|
|      1|       1.0|   45|
+-------+----------+-----+

AUC 0.895
\`\`\`

Positive weights push toward leaving, negative ones toward staying. Long absence and complaints push hardest; spending, visits and using the app pull back. Because columns are scaled, the sizes can be compared.

## 3. SVM or tree?

| | Three-level tree | Linear SVM |
| :--- | ---: | ---: |
| Found of 72 leavers | 52 | 45 |
| False alarms | 42 | 14 |
| AUC | 0.772 | 0.895 |

The SVM ranks customers better and raises far fewer false alarms, but misses 7 more people. The tree is easier to tell as rules. If the border is curved, an SVM can bend the road with a **kernel**; Spark's linear version cannot, while scikit-learn can.

> [!TIP] Always scale before using an SVM
> An SVM measures distance to the road, so a column in large units takes over, as in kNN. Decision trees do not need scaling.

> [!WARNING] A common mistake
> Reading an SVM score of 1.15 as "115% likely to leave". For probabilities use logistic regression or add a calibration step.

> Source: [Spark MLlib guide: linear SVM](https://spark.apache.org/docs/latest/ml-classification-regression.html)`,"1jpqahs3qxn":`> Lesson question: **to a computer a photo is only a table of numbers. How does it see that a shelf is empty?**

After this lesson, you can calculate a small convolution, name the layers of a CNN and propose a sensible use of images in a shop *(CLO1, CLO2, CLO4)*.

## 1. A magnifier sliding over the picture

A **convolutional neural network (CNN)** slides a small window, often 3 × 3 numbers, over the picture. At each place it multiplies pairs of numbers and adds them. A window suited to a certain stroke gives a large number exactly where that stroke is.

> [!EXAMPLE] Example 4: Find the upright edge of a book
> **Picture:** every row is 0, 0, 0, 9, 9, 9: dark on the left, bright on the right.
>
> **Window:** three equal rows: -1, 0, 1.
>
> **On the dark area:** each row 0 × (-1) + 0 × 0 + 0 × 1 = 0. Total 0.
>
> **On the edge:** each row 0 × (-1) + 0 × 0 + 9 × 1 = 9. Three rows give 27.
>
> **Conclusion:** a whole row gives 0, 27, 27, 0: large numbers appear exactly at the edge. In a CNN nobody writes the windows; the machine learns them.

## 2. Layers in a row

1. **Convolution:** many windows look for upright lines, flat lines, corners, dots.
2. **Pooling:** each 2 × 2 block keeps only its largest number. The picture shrinks, and an object that shifts a little is still recognized.
3. **Repeat** a few times: strokes, shapes, objects.
4. **The last layer** decides: "empty shelf" or "full shelf".

A small test shows the benefit. We take the 1,797 handwritten digits of 8 × 8 pixels in scikit-learn and learn in two ways: from raw pixels, or through convolution and pooling (four hand-made windows, not a full CNN). Then we push every test picture one pixel to the right.

| Way of looking | Normal test pictures | Pictures shifted by 1 pixel |
| :--- | ---: | ---: |
| Raw pixels | 97.0% | 39.3% |
| Through convolution and pooling | 98.5% | 69.4% |

The pixel method nearly collapses because of a tiny shift. People photographing shelves never stand on the same spot, so tolerating shifts is vital.

## 3. Where does Spark come in?

The syllabus puts CNN in the Spark chapter, but Spark's machine learning library **has no CNN**; it only has an ordinary multilayer network. CNNs are trained with PyTorch or TensorFlow. Spark does two jobs around them: preparing millions of images and labels before training, and spreading new images over many machines for scoring afterwards.

> [!TIP] Start with 200 photos of your own
> Take a model already trained on millions of pictures and adjust it with 200 photos of your shelves. This is **transfer learning**, usually far cheaper than training from scratch.

> [!WARNING] A common mistake
> Adding face recognition of customers "while we are at it". Counting empty shelves needs no faces. Biometric data are sensitive and far more tightly regulated.

> Source: [Spark MLlib guide, list of built-in algorithms](https://spark.apache.org/docs/latest/ml-classification-regression.html); test run on 27 December 2026.`,"1hhf9ve5s6w":`> Lesson question: **if you spend VND 1 million more on ads, how much does revenue rise, and does it pay?**

After this lesson, you can read regression coefficients, check whether ads pay and use residuals to spot anomalies *(CLO1, CLO2)*.

## 1. The equation of a shop

**Linear regression** adds up effects: each factor contributes a part. The data have 115 rows: 5 places × 23 months, with monthly ad spending (\`ads.csv\`, thousand VND). The model learns on the first 100 rows (to August 2026) and is tested on the last 15, because with time you may not learn from the future.

\`\`\`python
from pyspark.sql import SparkSession, functions as F
from pyspark.ml.feature import VectorAssembler
from pyspark.ml.regression import LinearRegression
spark = SparkSession.builder.master('local[2]').getOrCreate()
sales = spark.read.csv('sales.csv', header=True, inferSchema=True)
ads = spark.read.csv('ads.csv', header=True)
m = (sales.withColumn('month', F.date_format('date', 'yyyy-MM'))
     .groupBy('month', 'store_id')
     .agg(F.sum(F.expr('qty * unit_price * (1 - discount)')).alias('revenue'))
     .join(ads, ['month', 'store_id'])
     .withColumn('ad_spend', F.col('ad_spend').cast('int'))
     .withColumn('school', F.substring('month', 6, 2).isin('08', '09').cast('int'))
     .withColumn('holiday', F.substring('month', 6, 2).isin('12', '01').cast('int')))
for s in ('S2', 'S3', 'S4', 'S5'):
    m = m.withColumn(s, (F.col('store_id') == s).cast('int'))
cols = ['ad_spend', 'school', 'holiday', 'S2', 'S3', 'S4', 'S5']
m = VectorAssembler(inputCols=cols, outputCol='features').transform(m)
model = LinearRegression(labelCol='revenue').fit(m.filter("month < '2026-09'"))
print('intercept', round(model.intercept))
for name, b in zip(cols, model.coefficients):
    print(f'{name:9} {b:9.2f}')
check = model.evaluate(m.filter("month >= '2026-09'"))
print('R2 learn', round(model.summary.r2, 2), ' test', round(check.r2, 2))
print('mean error, learn', round(model.summary.meanAbsoluteError),
      ' test', round(check.meanAbsoluteError))
\`\`\`

\`\`\`text
intercept 27286
ad_spend       3.65
school     10379.72
holiday     9027.09
S2        -11428.54
S3        -12173.37
S4        -19160.42
S5         -6075.96
R2 learn 0.7  test 0.58
mean error, learn 4021  test 5747
\`\`\`

Read the table (thousand VND a month): the base shop is Sai Gon (S1) at 27,286. Back-to-school adds 10,380; December and January add 9,027. Thu Duc, Da Nang, Can Tho and Online are lower than Sai Gon by the amounts shown, other things equal.

> [!EXAMPLE] Example 5: Do the ads pay?
> **Coefficient:** 3.65. An extra VND 1,000 of ads goes with about VND 3,650 more revenue.
>
> **Gross profit:** the chain's gross margin is 34.5%, so 3,650 × 34.5% = VND 1,259, above 1,000. It pays, but thinly.
>
> **Certainty:** the 95% confidence range is 2.3 to 5.0 while break-even is 1 / 0.345 = 2.9. The data do not rule out a loss.
>
> **Conclusion:** do not double the budget. Test it: raise ads for two months in two shops picked at random and measure again.

## 2. Errors are news too

On the three test months the model is off by VND 5,747 thousand per shop per month on average. Two lazy methods do worse: last year's figure for the same month is off by 6,662, the shop's average by 7,391. The model is useful, if rough.

| Da Nang | Model expects | Actual | Gap |
| :--- | ---: | ---: | ---: |
| September 2026 | 32.8 | 22.1 | -10.7 |
| October 2026 | 24.2 | 16.0 | -8.2 |
| November 2026 | 18.8 | 9.8 | -9.0 |

Unit: million VND. Three months in a row 8 to 11 million below the estimate is an **alarm**: something the model does not know. It is the stationery story from Lesson 2.5, now found by the machine without anyone drilling down.

> [!TIP] Use the forecast as a dashboard baseline
> Instead of turning red when below last month, turn red when below the forecast by more than twice the usual error. October after back-to-school will stop giving false alarms.

> [!WARNING] A common mistake
> Drawing cause from a coefficient. If Pine Leaf always advertises more in busy months, ads look very effective even if they do nothing. Season variables help; only an experiment settles it.

> Source: [Spark MLlib guide: linear regression](https://spark.apache.org/docs/latest/ml-classification-regression.html)`,"60ww5v367p":`> Lesson question: **how many customers should get a voucher to earn the most?**

After this lesson, you can read a confusion matrix, work out profit at each cut-off and design a score table for a BI report *(CLO1, CLO2, CLO3, CLO4)*.

## 1. The confusion matrix

Take the SVM result from Lesson 4.3 on 317 customers:

| | Machine says: leave | Machine says: stay |
| :--- | ---: | ---: |
| Really left | 45 | 27 |
| Really stayed | 14 | 231 |

- **Precision:** 45 / (45 + 14) = 76%. Of every 4 people flagged, 3 are right.
- **Recall:** 45 / (45 + 27) = 63%. Under two thirds of the leavers are found.
- **Accuracy:** (45 + 231) / 317 = 87%, which sounds nice but hides the 27 people missed.

## 2. The cut-off is a business decision

Logistic regression gives each customer a probability of leaving. Vouchers go to those above a **cut-off**. Ha's assumptions: each voucher costs VND 30,000; of the leavers who receive one, 30% stay; each one who stays brings VND 400,000 of gross profit.

\`\`\`python
from pyspark.sql import SparkSession, functions as F
from pyspark.ml import Pipeline
from pyspark.ml.classification import LogisticRegression
from pyspark.ml.feature import VectorAssembler
from pyspark.ml.functions import vector_to_array
spark = SparkSession.builder.master('local[2]').getOrCreate()
c = spark.read.csv('customers.csv', header=True, inferSchema=True)
cols = ['uses_app', 'visits', 'spend', 'recency', 'complaints', 'late_orders']
train, test = c.randomSplit([0.75, 0.25], seed=7)
model = Pipeline(stages=[VectorAssembler(inputCols=cols, outputCol='features'),
                         LogisticRegression(labelCol='churned')]).fit(train)
scored = model.transform(test).withColumn('risk', vector_to_array('probability')[1])
print('cut-off  sent  leavers  profit (thousand VND)')
for cut in (0.0, 0.1, 0.2, 0.3, 0.4, 0.5, 0.6, 0.7):
    s = scored.filter(F.col('risk') >= cut)
    sent, left = s.count(), s.filter('churned = 1').count()
    print(f'{cut:7} {sent:5} {left:8} {round(left * 0.3 * 400 - sent * 30):7}')
\`\`\`

\`\`\`text
cut-off  sent  leavers  profit (thousand VND)
    0.0   317       72    -870
    0.1   169       67    2970
    0.2   117       60    3690
    0.3    93       56    3930
    0.4    78       53    4020
    0.5    62       47    3780
    0.6    52       42    3480
    0.7    37       32    2730
\`\`\`

> [!EXAMPLE] Example 6: Read the profit table
> **Send to everyone:** 317 vouchers cost 9,510 thousand; 72 × 30% of customers are kept, bringing 8,640. A loss of VND 870 thousand.
>
> **Cut-off 0.4:** 78 vouchers, 53 of them to leavers. 53 × 0.3 × 400 - 78 × 30 = VND 4,020 thousand, the highest.
>
> **Theory:** send when probability × 0.3 × 400 exceeds 30, that is above 0.25. The table shows profits from 0.2 to 0.5 are close (3,690 to 4,020).
>
> **Conclusion:** with 317 customers do not argue over 0.3 or 0.4. What is certain: selective sending earns, mass sending loses. The 30% is an assumption to be tested with a control group.

## 3. Bring scores into the report

1. Each month the program writes a small table: \`customer_id\`, \`risk\`, \`scored_on\`.
2. Power BI loads it as an extra table about customers, joined by \`customer_id\`.
3. Each shop manager sees their own list, sorted by risk, with a plain reason: "away 95 days, one complaint".
4. The person who calls records the result. It feeds the next training.

> [!TIP] Hold back 10%
> Pick 10% of the high-risk group at random and send nothing. After three months compare how many stayed. It is the only way to know the voucher really works.

> [!WARNING] A common mistake
> Showing risk scores to customers or all staff. A score is a guess about a person. Only those who must act should see it, and customers have the right to know how their data are used.

> Source: code run with PySpark 4.3.0 on 27 December 2026; yours may differ by a few customers with another version.

## Exercises and self-check

1. A group has 50 customers, 10 of whom left. Find its Gini.
2. A model flags 80 people as leaving and is right on 48. In fact 60 left. Find precision and recall.
3. The ad coefficient is 2.5 and the gross margin 30%. Should you spend more?

> [!NOTE] Answers
> Question 1: 1 - 0.2 × 0.2 - 0.8 × 0.8 = 0.32. Question 2: precision 48 / 80 = 60%, recall 48 / 60 = 80%. Question 3: each VND 1 of ads brings 2.5 × 30% = VND 0.75 of gross profit, a loss; continue only for another measurable reason, such as new customers who return often.`,"1wj528l2jnc":"Driver and executor","1w4rk4v0qr8":"The driver assigns work and collects results; executors work on pieces of data",k1etg428zx:X,"12zad8xfdrm":"Spark runs only when a result is needed, such as show()",pzgfyz536h:Y,y3a0aozxqh:Q,"1w19hj0fepj":"Support vector","72x1kt1t08":"Points at the edge that fix the SVM's dividing line",tpljrpj54m:K,cp1c38dvyc:J,ttea2b9zbk:Z,seb2bv2u85:$,m755io5gv9:ee,alfjmjf2lm:ne,"274bpwnxj7y":"The best cut-off","14a586lfl60":"The one with the highest profit, not the highest accuracy","3ry3s3yxn9":"Which case suits Spark best?","1f5ywor2jxh":"A 500-row Excel sheet","182oeys1ceg":"Writing a Word report","1m0c515yvtz":"Several TB that do not fit one machine","1b9wv4usdko":"A single chart","6s2p2anuon":"Spark splits big data over machines; small jobs only gain overhead.","1am8hfmupp0":"In an SVM, which points fix the dividing line?",t93pvy1cil:te,"1124dm1z311":"The farthest points","25w08wfpb9d":"The average point","1ojihai2ezq":"All points equally","15d3gcsnohh":"They are the support vectors; moving distant points changes nothing.",sdtujurgfr:oe,"1ocax8vxpaa":"Raises image resolution","33zmepcf5s":"Shrinks and tolerates small shifts","170dxdotqfw":"Removes labels",q0m81vw933:se,"9y81iu9js":"Keeping the largest number in each block gives similar results even if the object shifts slightly.","1oj0wvfpwqv":'The coefficient of "back-to-school" is 10,380 (thousand VND). Which reading is right?',"2n23h75km":"August always earns exactly 10,380",l2pt3rh2r8:ae,"1z5jm92qpsa":"Revenue rises 10,380 times","14efke91op8":"Other things equal, back-to-school months are about 10,380 higher",l2ocnozykq:re,"1r23arwx7cp":"The model shows that long-absent customers tend to leave. Which statement goes beyond the data?","2dqlk3aall0":"A long absence is a warning sign","24kd6mtjhrh":"Long-absent customers deserve a check","1yw46zhzlqh":"The reason for absence should be explored",s4cg5db2aq:ie,"1ie6fpy8ah9":"A sign is not a cause; the effect must be tested.","1fk6si7tdyz":"A group has 40 customers and 20 left. What is its Gini?","1qusb07ghrs":"0.25",qklizygfke:"0.5",q5pmblecpi:he,fhcwuo2uxl:le,"1a26utq60eh":"80% and 40%",p6u8mjc1x5:ce,"2e6pviyhle8":"50% and 40%","1k66orh59gz":"80% and 50%","84tt0gdvgb":"Precision 40 / 50 = 80%; recall 40 / 100 = 40%.","19y1ya19su5":"A voucher costs VND 20,000; 25% of leavers stay because of it; each brings VND 200,000 of profit. Send when the probability of leaving is above what?","25hfyzrx3bd":"0.1",ee72sdvxc6:"0.4","14ahoosadky":"0.8","1zfy96bxxfc":"We need probability × 25% × 200,000 above 20,000, so probability above 20,000 / 50,000 = 0.4.","1705qnbfwof":`> Lesson question: **how can next month's file be cleaned with a single click?**

After this lesson, you can load web data into Power BI, record the cleaning steps and check the result against known numbers *(CLO2, CLO3)*.

## 1. Getting ready

- **Power BI Desktop is free**, from the Microsoft Store (updates itself) or as a download. It needs Windows 10 or later and at least 2 GB of RAM, better 4 GB. The requirements page updated in October 2026 lists no macOS version.
- **On a Mac or a weak computer:** use the university lab, or build the equivalent with PivotTables in a spreadsheet. The check numbers are the same.
- **Data:** the four main files and the dirty file are on the page "Pine Leaf dataset" in the Overview. No download needed; Power BI reads from the link.

## 2. Load a file from the web

1. Choose **Home**, **Get data**, **Web**. Paste the link of \`products.csv\` and press **OK**.
2. If asked how to sign in, choose **Anonymous**, since the file is public.
3. Press **Transform Data**, not **Load**. The Power Query window opens.
4. Repeat for \`stores.csv\`, \`customers.csv\` and \`sales.csv\`.

**The dot and comma trap.** On Windows set to Vietnamese style, 0.05 may be read as 5 or give an error, because there the dot separates thousands. The safe way: right-click the column name, **Change Type**, **Using Locale**, choose **Decimal Number** and **English (United States)**. Do this for \`discount\`; use Using Locale for dates too.

## 3. Ten steps to clean sales_raw.csv

First delete the **Changed Type** step that Power Query adds by itself, so every column stays text.

| Step | What to click | Which fault |
| ---: | :--- | :--- |
| 1 | Column shop, filter, untick TOTAL | Total rows |
| 2 | Select all columns, **Remove Rows**, **Remove Duplicates** | Duplicates |
| 3 | Columns shop and product: **Format**, **Trim** | Extra spaces |
| 4 | Column product: **Format**, **lowercase** | Mixed capitals |
| 5 | Column price: **Replace Values**, k to 000 | 35k |
| 6 | Column price: type **Whole Number** | Text to number |
| 7 | Column discount: empty to 0%, then type **Percentage** with Using Locale | Empty cells |
| 8 | **Conditional Column**: if date contains / then "VN", else "ISO" | Two date styles |
| 9 | **Custom Column** that reads each style (formula below) | Dates read backwards |
| 10 | Remove old columns, give the steps clear names | Readable by others |

The formula for step 9, in the M language:

\`\`\`powerquery
if [style] = "VN"
then Date.FromText([date], [Format = "dd/MM/yyyy", Culture = "en-US"])
else Date.FromText([date], [Format = "yyyy-MM-dd", Culture = "en-US"])
\`\`\`

Each click is recorded as a line in **Applied Steps**. Next month just change the file link and press **Refresh**; the ten steps run again.

> [!EXAMPLE] Example 1: Three numbers that prove you are right
> **Rows:** 70.
>
> **Total units:** 117. If you get 120, you skipped step 2; if 190, you skipped both step 1 and step 2.
>
> **Revenue:** VND 9,776,000. If higher, check the discount column.
>
> **Conclusion:** cleaning is not finished until you reconcile.

> [!TIP] Turn off loading for helper tables
> Right-click the query and untick **Enable load**. The model is lighter and users do not see spare tables.

> [!WARNING] A common mistake
> Letting Power Query guess the date type in a file with two styles. It guesses from the first rows and your computer's settings; yours may be right and your lecturer's wrong.

> Source: [Microsoft Learn: get Power BI Desktop](https://learn.microsoft.com/en-us/power-bi/fundamentals/desktop-get-the-desktop); [common query tasks](https://learn.microsoft.com/en-us/power-bi/transform-model/desktop-common-query-tasks)`,"23wqflcy9j5":`> Lesson question: **why does the chart show five shops with exactly the same revenue?**

After this lesson, you can connect four dimension tables to sales, create a date table and spot a badly connected model *(CLO2, CLO3)*.

## 1. A date table of your own

The sales table holds only days with sales. To work out months, quarters and last year's figures, Power BI needs a table with **every day in a row**. Go to **Modeling**, **New table**, and paste:

\`\`\`dax
Dates =
ADDCOLUMNS (
    CALENDAR ( DATE ( 2025, 1, 1 ), DATE ( 2026, 12, 31 ) ),
    "Year", YEAR ( [Date] ),
    "Quarter", "Q" & QUARTER ( [Date] ),
    "Month", MONTH ( [Date] ),
    "YearMonth", FORMAT ( [Date], "YYYY-MM" )
)
\`\`\`

Then right-click Dates, choose **Mark as date table**, column Date. The DAX documentation asks for this before using time functions. The table has 730 rows.

## 2. Four relationships

Open **Model view** and drag the key from each dimension to sales:

| One (dimension) | Many (fact) | Filter direction |
| :--- | :--- | :---: |
| Dates[Date] | sales[date] | Single |
| products[product_id] | sales[product_id] | Single |
| stores[store_id] | sales[store_id] | Single |
| customers[customer_id] | sales[customer_id] | Single |

The arrow runs from dimension to fact: pick "Da Nang" in stores and sales is filtered. Do not switch on two-way filters "to be safe"; they slow the model and give puzzling results.

> [!EXAMPLE] Example 2: The sign of a missing relationship
> **Situation:** the chart by shop shows five equal bars, each VND 3,054.1 million.
>
> **Read the number:** 1,530.6 + 1,523.6 = 3,054.2, the whole two years of revenue (0.1 off from rounding). Every shop is getting the grand total.
>
> **Fix:** connect stores with sales by store_id. The five bars must add up to the total.
>
> **Conclusion:** when every group has the same number, suspect the relationship first and the formula second.

## 3. Tidy the model for its users

- **Hide keys** and technical columns (store_id, line_id) from the Data pane.
- **Use the reader's words:** "Revenue", not "rev_amt_net".
- **Create hierarchies** Year, Quarter, YearMonth and region, store for one-click drill-down.
- **Write a description** for each key figure. Both people and Copilot read it.

> [!TIP] Keep a test page
> Make a page called "Check" with one table: year, orders, revenue. Compare it with your known numbers after every change. Hide the page when you publish.

> [!WARNING] A common mistake
> Putting the date from sales on the axis instead of Dates[Date]. It looks right at first, but the last-year functions in Lesson 5.4 will return blanks.

> Source: [Microsoft Learn: star schema](https://learn.microsoft.com/power-bi/guidance/star-schema); [time intelligence functions in DAX](https://learn.microsoft.com/en-us/dax/time-intelligence-functions-dax)`,"2bb9i4qmr13":`> Lesson question: **is the chain's profit margin the average of the five shops' margins?**

After this lesson, you can write six basic measures, explain filter context and use CALCULATE to change it *(CLO2, CLO3)*.

## 1. A measure is a question, not a number

A **calculated column** is worked out once for each row and stored. A **measure** stores nothing; it is worked out as you look, for exactly the rows now filtered. All active filters (slicers, table rows and columns) form the **filter context**. The same measure \`Revenue\` gives different numbers in the cell "Da Nang, November" and in "Total" because the context differs.

## 2. The first six measures

Press **New measure** for each formula:

\`\`\`dax
Revenue =
SUMX ( sales, sales[qty] * sales[unit_price] * ( 1 - sales[discount] ) )

Cost =
SUMX ( sales, sales[qty] * RELATED ( products[unit_cost] ) )

Profit = [Revenue] - [Cost]

Margin = DIVIDE ( [Profit], [Revenue] )

Orders = DISTINCTCOUNT ( sales[order_id] )

Order value = DIVIDE ( [Revenue], [Orders] )
\`\`\`

- \`SUMX\` goes row by row, multiplies and adds. \`RELATED\` fetches the cost from products.
- \`DIVIDE\` returns a blank when the denominator is 0, instead of an error in the middle of a meeting.
- \`DISTINCTCOUNT\` counts receipts, not lines: 2026 has 9,636 lines but only 5,909 receipts.

Check against 2026 (worked out in Python from the same data): revenue VND 1,523.6 million, gross profit VND 526.1 million, margin 34.5%, order value VND 257.8 thousand.

> [!EXAMPLE] Example 3: Do not average rates
> **Margins in 2026:** Can Tho 36.5%, Da Nang 35.6%, Online 30.0%, Sai Gon 36.4%, Thu Duc 36.5%.
>
> **Simple average:** 35.0%.
>
> **Correct:** 526.1 / 1,523.6 = 34.5%. Online is the largest and has the thinnest margin, so it pulls the total down.
>
> **Conclusion:** the measure \`Margin\` is right at every level because it divides totals again instead of averaging.

## 3. CALCULATE: change the context, then calculate

\`\`\`dax
Online revenue = CALCULATE ( [Revenue], stores[store] = "Online" )

Share of chain =
DIVIDE ( [Revenue], CALCULATE ( [Revenue], REMOVEFILTERS ( stores ) ) )
\`\`\`

\`CALCULATE\` takes a calculation and a list of filter changes. The first line **sets** the shop to Online; if the column already has a filter, the new one replaces it. The second **removes** the shop filter in the denominator to get the whole chain, while the numerator still follows each shop.

Check: in 2026 the Online row of \`Share of chain\` must be 419.5 / 1,523.6 = 27.5%, and the five rows add to 100%.

> [!TIP] Short names, new lines
> Let each measure do one thing, then combine: \`Margin\` uses \`Profit\`, \`Profit\` uses \`Revenue\`. Fix \`Revenue\` once and the whole report follows.

> [!WARNING] A common mistake
> Dragging unit_price into a chart and letting Power BI sum it. A sum of unit prices means nothing. Hide the column and show users only measures.

> Source: [Microsoft Learn: CALCULATE function](https://learn.microsoft.com/en-us/dax/calculate-function-dax)`,"77gfnws9vw":`> Lesson question: **does Power BI know by itself that 2026 has only 11 months so far?**

After this lesson, you can write last-year and year-to-date measures and fix the unfinished-year error *(CLO2, CLO3)*.

## 1. Three time measures

\`\`\`dax
Revenue LY =
CALCULATE ( [Revenue], SAMEPERIODLASTYEAR ( Dates[Date] ) )

Growth = DIVIDE ( [Revenue] - [Revenue LY], [Revenue LY] )

Revenue YTD = TOTALYTD ( [Revenue], Dates[Date] )
\`\`\`

\`SAMEPERIODLASTYEAR\` takes the dates shown and moves them back one year. \`TOTALYTD\` adds up from the start of the year to the last date shown. With YearMonth on rows you should see (million VND):

| Month | Revenue | Revenue LY | Growth |
| :--- | ---: | ---: | ---: |
| 2026-08 | 181.1 | 163.3 | 10.9% |
| 2026-09 | 150.1 | 156.1 | -3.9% |
| 2026-10 | 112.4 | 103.3 | 8.8% |
| 2026-11 | 115.8 | 115.9 | -0.1% |

## 2. The trap in the total row

> [!EXAMPLE] Example 4: Every month right, the year wrong
> **What happens:** in the "2026" row, Dates holds all 365 days, including December with no sales yet. The function goes back and takes all 12 months of 2025.
>
> **Wrong result:** 1,523.6 / 1,530.6, shown as down 0.5%.
>
> **Right result:** 1,523.6 / 1,385.9, up 9.9%.
>
> **Conclusion:** this is the story that opened the course. The software is not wrong; it answered a question you did not mean to ask.

The fix: take only dates that already have data.

\`\`\`dax
Revenue LY (same days) =
VAR LastSale =
    CALCULATE ( MAX ( sales[date] ), REMOVEFILTERS () )
RETURN
    CALCULATE (
        [Revenue],
        SAMEPERIODLASTYEAR (
            CALCULATETABLE ( VALUES ( Dates[Date] ), Dates[Date] <= LastSale )
        )
    )
\`\`\`

\`LastSale\` is 30 November 2026. Later dates are dropped before going back a year. Put the new measure into \`Growth\` and the total shows 9.9%.

## 3. Moving average: less noise

Monthly revenue jumps with the seasons. A **three-month moving average** gives a calmer line:

\`\`\`dax
Revenue 3M avg =
DIVIDE (
    CALCULATE (
        [Revenue],
        DATESINPERIOD ( Dates[Date], MAX ( Dates[Date] ), -3, MONTH )
    ),
    3
)
\`\`\`

For November 2026: (150.1 + 112.4 + 115.8) / 3 = VND 126.1 million. This line lags reality, so use it for trends, not for alarms.

> [!TIP] Show "data up to" on the report
> Make a card showing \`MAX(sales[date])\`. Readers see where the data stop and avoid false comparisons.

> [!WARNING] A common mistake
> Comparing the Tet month with the same month last year and forgetting that Tet moves. It falls in January or February. Combine the two months when comparing.

> Source: [Microsoft Learn: SAMEPERIODLASTYEAR function](https://learn.microsoft.com/en-us/dax/sameperiodlastyear-function-dax)`,"189nzdsg2uh":`> Lesson question: **with the same two numbers, why does one chart look like a 10% rise and another like three times?**

After this lesson, you can choose a chart by the question, keep axes honest and use color on purpose *(CLO1, CLO3)*.

## 1. Six questions, six choices

| Question | Use | Avoid | Pine Leaf example |
| :--- | :--- | :--- | :--- |
| Who is bigger? | Horizontal bars, sorted | Pie with many slices | Revenue of five places |
| Change over time? | Line | 3D columns | Revenue over 23 months |
| Part of a whole? | 100% stacked bar, pie of 2 to 3 slices | Two pies side by side | Online share |
| Are two numbers related? | Scatter | Two vertical axes | Ads and revenue |
| Is the target met? | Card with target, bullet bar | Speedometer | Revenue against plan |
| Exactly how much? | Table with shading | Chart full of labels | Table for accounting |

Microsoft's design page gives the same advice: bars and columns are better for comparing values, pies suit fewer than eight categories, and 3D charts should be avoided.

## 2. The cut axis: how truth becomes a lie

> [!EXAMPLE] Example 5: A 10% rise that looks like 2.6 times
> **Real figures:** VND 1,385.9 and 1,523.6 million, up 9.9%.
>
> **Axis starting at 1,300:** the first column is 85.9 high, the second 223.6. The height ratio is 223.6 / 85.9 = 2.6.
>
> **Axis starting at 0:** the height ratio is the true 1.099.
>
> **Conclusion:** **bars** must start at 0 because the eye reads length. **Lines** may not, because the eye reads slope, but label the axis clearly.

## 3. Color points; it does not decorate

- **One accent color.** All bars gray, Da Nang orange. The reader knows where to look.
- **One meaning per color** across the report: if blue is Online, do not use blue for "Books".
- **Do not rely on red and green alone.** Some people cannot tell them apart; add arrows or words.
- **Let the title state the finding:** "Da Nang down 18% since July" instead of "Revenue by month".

> [!TIP] The five-second test
> Show the chart to a newcomer for five seconds and cover it. Ask: "What do you remember?" If they recall nice colors but no finding, draw it again.

> [!WARNING] A common mistake
> Two vertical axes on one chart "to show a link". By changing the scale any two lines can be made to run together. Use two charts or a scatter plot.

> Source: [Microsoft Learn: dashboard design tips](https://learn.microsoft.com/en-us/power-bi/create-reports/service-dashboards-design-tips)`,"25fwunbcmek":`> Lesson question: **Ha sees Da Nang in red. How can she find the reason herself without calling Nam?**

After this lesson, you can add four kinds of interaction to a report and decide when not to *(CLO2, CLO3)*.

## 1. Four kinds of interaction

| Feature | Answers | How |
| :--- | :--- | :--- |
| **Slicer** | "What about my shop only?" | Add a slicer on stores[store], in the same place on every page |
| **Drill-down** | "Which month of that year?" | Use the hierarchy Year, Quarter, YearMonth; press the down arrow |
| **Drillthrough** | "Show me everything about Da Nang" | Make a page "Shop detail" and drag stores[store] into the Drillthrough well |
| **Bookmark** | "Take me back to the starting view" | Save the page state as a bookmark and link a button |

For drillthrough, Power BI adds a back button by itself. A reader right-clicks the Da Nang bar, chooses **Drill through**, and the detail page opens already filtered. The field must be present on both pages.

## 2. Four pages of the Pine Leaf report

1. **Overview:** four cards (revenue, growth on the same days, margin, order value), one 23-month line, one bar chart by shop.
2. **Shops and categories:** a month by shop heat map and category bars.
3. **Shop detail:** the drillthrough page, two years side by side by category and item.
4. **Customers to contact:** the risk list from Chapter 4, showing only customer codes.

> [!EXAMPLE] Example 6: Three clicks to the answer
> **Click 1:** on Overview, set the slicer to July to November. Da Nang is down 18.4%, the lowest.
>
> **Click 2:** right-click Da Nang and drill through to the detail page.
>
> **Click 3:** click stationery. All seven items are down.
>
> **Conclusion:** each page should answer one question and open the way to the next. After four clicks a busy person gives up.

## 3. Updates worth knowing

The December 2026 version adds buttons that filter and sort, Shift-click to pick several slicer items, and a choice of where matrix totals go. The Q&A feature is ending, so do not build pages on it. Screens in videos may differ from yours; search by feature name.

> [!TIP] Write instructions on the page
> One small line: "Right-click a bar to see shop details." Most users do not know that drillthrough exists.

> [!WARNING] A common mistake
> Ten slicers on one page. Readers forget what they filtered and draw wrong conclusions. Keep three at most, with a "Clear filters" button.

> Source: [Microsoft Learn: drillthrough](https://learn.microsoft.com/en-us/power-bi/create-reports/desktop-drillthrough); [December 2026 update](https://community.fabric.microsoft.com/blog/fbc_pbiupdatesblog/power-bi-december-2026-feature-summary/5452242)

## Exercises and self-check

1. Write measures for the revenue of the Toys category and its share of the total.
2. Two shops: A earns 200 with profit 60; B earns 800 with profit 160. Find the overall margin and compare with the average of the two margins.
3. Choose a chart: (a) compare revenue of 24 items; (b) online share over 23 months; (c) do ads go with revenue?

> [!NOTE] Answers
> Question 1: \`CALCULATE([Revenue], products[category] = "Toys")\`, then \`DIVIDE\` by \`CALCULATE([Revenue], REMOVEFILTERS(products))\`. Question 2: 220 / 1,000 = 22%, while the average of 30% and 20% is 25%, wrong because B is four times A. Question 3: (a) sorted horizontal bars; (b) line; (c) scatter.`,"12d0q0g5ycb":"Where data are loaded and cleaned; each action is recorded and can be rerun","1mm8lr6uyoe":"A formula worked out as you look, under the current filters","2dnsmuqd4sc":"Filter context","27cfab1rj9h":"All filters acting on a cell: slicers, rows, columns",azsknvf5oe:de,gnw07mzykl:ue,z5zu4hbgdo:me,"21hadx7i6cn":"Holds every day in a row, is marked, and feeds time functions","1u77wm59435":"Moves the current dates back one year",jrorn896c6:pe,"210syiga8eu":"Axis of a bar chart","1p8j5ccwaj8":"Must start at 0","161zi9i6pg8":"Which tool in Power BI is used to clean data?",pp70e5aztp:fe,"13n7305876g":"Which function changes the filter context before calculating?",o7mwk6o9jy:ge,w9yticd2l:we,"18nb3szho2p":"The shops really sell the same","2dh167up41x":"No relationship between stores and sales",c2h40rytf8:ye,htb36gyqpy:be,"1adkjdksxbq":"The shop filter does not reach the sales table, so each bar gets the total.",f7ik9v7ptv:ve,"760wa8lzzu":"A pie with 12 slices",iz2y4fqekp:ke,auhamp6qiw:Ae,"1kbjaorvbie":"Horizontal bars, sorted",is4og9hum9:Te,"1pi3il3key6":"Why may Growth in the 2026 total be wrong even though each month is right?","17xvivxeq8u":"Because DAX cannot add","27ie0uly6v8":"Because there is no slicer","1dlocooyl5m":"Because dates are numbers","18tu0pepqux":"It compares 11 months with all 12 of last year",xh2ayyxuq0:xe,"1kqob2lss4b":"A earns 300 with profit 90; B earns 700 with profit 140. What is the overall margin?",umnxifndqo:De,"275fnaxjb4q":"Bars of 100 and 110 are drawn on an axis starting at 90. How many times taller does the second look?","1le31qs9spb":"1.1 times",ifpfnjvn8r:Le,"23bxcuxs9u":"The heights are 10 and 20, so it looks double although the rise is 10%.","29u9dv2qmbv":"Revenue in September, October and November is 150, 120 and 90. What is the three-month moving average in November?",xdivnd2kme:Se,"1juwry8zfoe":`> **AI use level: AI-0 (no AI while presenting and answering questions).** While preparing, your group may use AI to draft DAX formulas and check spelling, but every number must be checked by you and every member must be able to explain each measure. The last slide states what AI helped with.

## Requirements

The same group, prepared from week 5, presented in week 8. Build and present **a Power BI report that helps its reader make one decision** *(CLO1, CLO2, CLO3)*:

1. **Data:** the four Pine Leaf tables, or another open dataset with at least 5,000 rows and two dimensions. State the source and download date.
2. **Model:** a star schema, a marked date table and at least six measures, one of them a time measure free of the unfinished-year error (Lesson 5.4).
3. **A three-page report:** overview, analysis, detail. Include one slicer, one drillthrough and the data date.
4. **Proof of correctness:** a table comparing five report numbers with a second method (spreadsheet, SQL or the known numbers).
5. **Present for 15 minutes, then 5 minutes of questions.** Open with the conclusion, click through the live report, close with the decision needed. Every member speaks.

**What to submit:** the \`.pbix\` file, a PDF copy, at most 5 slides, the five-number check and a task list. Length and page counts are suggestions of the open course; at the university follow your lecturer. Without Windows use a computer lab, or build three equivalent pages in a spreadsheet and show the formulas.

> [!TIP] Rehearse with an outsider
> Hand them the mouse and ask only: "What do you see, and where would you click?" Where they stop is where the report needs work.

> [!WARNING] A live demo without a backup
> The projector or network may fail. Always bring the PDF and pictures of the three key clicks.`,mw0ruulw1r:Ce,"1vwobwq2o66":"Suitable charts, honest axes, purposeful color, titles that state findings.","23sl1z7fjyn":"Content (CLO1, CLO2)",tzq9c16cxx:Ne,czuaqk6ouw:Ie,kig6n9pd6:Pe,"19yu3h1oeml":"Delivery and answers (CLO3)","141vf4mcc25":"Opens with the conclusion, clear voice, every member speaks and can explain the measures.",rq09c0uvks:qe,"1p6vzqs8zz6":"15 minutes, within 1 minute either way.",ik6kineagg:Oe,hzha04tb8d:Ee,"1uzf6jgw2hk":`> Lesson question: **with names and phone numbers removed, is a customer file still personal data?**

After this lesson, you can score the quality of a file, explain the risk of re-identification and name three duties when using customer data *(CLO4)*.

## 1. Six quality checks

| Criterion | Question | On sales_raw.csv |
| :--- | :--- | :--- |
| Complete | Any empty cells? | 48 of 70 rows have no discount |
| Unique | Any repeats? | 3 repeated rows |
| Valid | Right type? | 21 prices written like "35k" |
| Consistent | Same thing, same spelling? | 22 dates in another style, 17 shop names with extra spaces |
| Timely | How recent? | Up to 30 November 2026 |
| Accurate | True to real life? | Compare with the till; the machine cannot know |

An empty discount may mean "no discount" or "forgot to write". Do not guess; ask the shop, then record the rule in a data dictionary.

## 2. Removing names is not anonymity

> [!EXAMPLE] Example 3: Count the people who stand alone in customers.csv
> **A file without names:** 1,200 customers, only codes.
>
> **Combine three columns:** city, card tier, uses the app. There are 24 groups and nobody stands alone.
>
> **Add the number of visits:** 113 people are already unique.
>
> **Add the amount spent:** 1,093 people are unique, that is 91%. Someone who knows one of your receipts can find your row and read the rest.
>
> **Conclusion:** to share data, group them in ranges (under VND 500 thousand, 500 thousand to 1 million…) and drop groups of fewer than 5 people.

## 3. The law in Vietnam as of December 2026

- **The Data Law 60/2024** took effect on 1 July 2025 and **the Personal Data Protection Law 91/2025** on 1 January 2026. Those who control data must manage access, assess risk and delete data when there is no reason to keep them.
- **Decree 330/2026**, in force since 19 August 2026, sets the fines: processing without valid consent, up to VND 50 million; treating silence as consent or going on after a customer withdraws, VND 50 to 70 million; unlawful trading of data, 2 to 10 times the gain, at most VND 3 billion.

For the risk scores of Lesson 4.6 this means: tell customers that purchase data are used to suggest offers, give them a way to refuse, show the list only to those who call, and delete old scores. This section explains the issue and does not replace legal advice.

## 4. Four ethical questions

1. **Would the customer be surprised** to learn we do this? If so, stop.
2. **Who loses when the machine is wrong?** A loyal customer ignored, or an employee unfairly rated?
3. **Is any group always missed?** People who do not use the app leave fewer data, so the model understands them less.
4. **Who can say no** to the machine's result, and how?

> [!TIP] A one-page data dictionary
> One line per column: name, meaning, unit, example, owner, personal data or not. The data page in the Overview has a sample.

> [!WARNING] A common mistake
> Sending the customer file through a group chat "to work faster". It stays on everyone's device and nobody can take it back. Use simulated data or aggregated tables.

> Source: [Decree 330/2026, EY Vietnam alert](https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf); [duties of data owners, Getfly (in Vietnamese)](https://getfly.vn/trach-nhiem-cua-chu-quan-du-lieu.html)`,f6gl9tf2f0:Re,"28tr1nx9i4m":`> Lesson question: **how do you know your group's BI project is finished and not just handed in?**

After this lesson, you can schedule, check and cross-check a BI project, and choose what to learn next *(CLO2, CLO3, CLO4)*.

## 1. Seven stages

| Stage | Main work | Hours | Evidence |
| :--- | :--- | ---: | :--- |
| 1 | Write the decision question and the user | 2 | One sentence with a date |
| 2 | Get the data, run six checks | 4 | Quality table |
| 3 | Clean in Power Query | 4 | Three matching numbers |
| 4 | Star model and date table | 3 | Picture of Model view |
| 5 | Measures and one mining model | 6 | Measure list, confusion matrix |
| 6 | A report of three to four pages | 6 | .pbix file and PDF |
| 7 | Decision page and talk | 5 | Two-minute talk |

The total is 30 hours, the time set for this chapter. A group of four may split the work, but stages 1 and 7 must be done together.

> [!EXAMPLE] Example 5: How one group chose its question
> **First version:** "Analyze Pine Leaf's sales." Too wide, and nobody decides anything.
>
> **Second version:** "Why is Online's margin thin?" Better, but only a diagnosis.
>
> **Final version:** "By 15 January 2027, how far should Ha cut the online discount from 11.4% without losing more than 5% of orders?"
>
> **Conclusion:** a good question has a decision maker, a date, a current number and an acceptable limit. It also shows what data are missing: only a price test tells how customers react.

## 2. Ten-point checklist

1. The chain's revenue for 11 months of 2026 is exactly VND 1,523.6 million.
2. Growth on the same period is up 9.9%, not down 0.5%.
3. Margin is divided from totals, not averaged.
4. Every bar chart starts at 0.
5. Chart titles state findings.
6. Each page answers one question and has at most three slicers.
7. The data date and source are on the page.
8. The mining model is tested on unseen data and compared with a simple guess.
9. No data that identify a customer are shown.
10. The decision page says what is not known.

## 3. Two groups check each other

Swap \`.pbix\` files with another group for 30 minutes. They do three things: recompute any one number in a spreadsheet, try every slicer to find breaks, and read your decision page and restate it in one sentence. If the sentence differs from what you meant, fix the presentation even if the numbers are right.

## 4. What to learn next?

Between January and May 2027 Power BI retires Q&A, the standalone Copilot page and visuals written in R or Python. Tools change; five things stay: asking questions, cleaning, star models, fair comparison, storytelling. Write a three-line plan: one skill for the next 30 days, one official source to read each month, one dataset from your own workplace or school for practice.

> [!TIP] Keep a portfolio
> Save the PDF of the report, the decision page and a short note: "What I would change next time." Employers read that last note more closely than you think. Use only simulated or open data.

> [!WARNING] A common mistake
> Spending three quarters of the time on colors and fonts and checking the numbers on the last night. Lock the numbers at stage 5, then make it look good.

> Source: [Microsoft Learn: end-to-end Power BI tutorial](https://learn.microsoft.com/en-us/power-bi/create-reports/tutorial-end-to-end-power-bi)

## Exercises and self-check

1. A shop's revenue rises from VND 400 to 462 million and its orders from 2,000 to 2,200. By what percent does order value change?
2. A company has 40 report viewers. Work out the monthly Pro cost and say whether to rent F64.
3. Rewrite "Analyze customers" as a question with a decision maker, a date and a number.

> [!NOTE] Answers
> Question 1: from VND 200 to 210 thousand per order, up 5% (and 1.10 × 1.05 = 1.155, matching 462 / 400). Question 2: 40 × 14 = USD 560 a month, far below F64, so use Pro. Question 3, one suggestion: "By 1 February, how many of the 1,200 customers should Ha send vouchers to for the highest extra profit?"`,"1i2yatfa5t9":"A number with a target, limits, an owner and an action","16h2kowebnf":"Splitting revenue",vkllqrtdr9:We,w7p9ngula5:Me,"14pv15vegp":"Filters data rows by viewer; applies only to Viewers","1wwgl1qbkyw":"Data dictionary","70jqq4q05a":"A table with the meaning, unit and owner of each column","1cguc363r0q":"Re-identification","1a0fglcsqzw":"Finding a person in nameless data by combining columns","156zpoh2ol6":"Valid consent",l7walz27wl:Be,"1xnhnfjlsf3":"Decision page",fpq3esekkp:ze,"12awzm88rd3":"Decision log",l8xhou1tjs:Ve,y0eoqlkxd5:je,qte6cylj3f:_e,"1hlt4eju676":"It is drawn in 3D",gzkoo1eur:Fe,"125pxh50e8s":"It is on the first page",beey8t1noj:Ue,gqr06tyxjh:Ge,sptsb9i9fx:He,pwhofo22h1:Xe,"1hghn1nsonm":"To speed up the computer","1i23oibxoeu":"To translate reports",forew2pnkq:Ye,"2ckuayd3d8s":"A shop manager is a Contributor in the workspace and still sees every shop although RLS is set. Why?",h5l4ic63kk:Qe,"1m30ujfn13l":"RLS applies only to people with the Viewer right","1temn611r0u":"Their computer has an old version",gbt16hynnb:Ke,"3xoj8qhoh5":"Admins, Members and Contributors are not filtered by RLS. Give the Viewer right or share an app.",apjpbvr5l5:Je,on3o9wrr15:Ze,b2qjueofk1:$e,"2f3uvohpn98":"Renaming the file is enough","2axi19towat":"Many people can still be recognized, so use ranges","1d4h8j2chov":"Combining a few detailed columns makes most customers unique.","1wkkvka22xb":"A customer does not answer the message asking to use their data. How should this be read?",sppmen096n:en,"26wujnymqjb":"Consent after 24 hours","187rmd1jhhi":"Consent if they are an old customer","2dx7rudd8ww":"No consent yet","1pxm82euegk":"Treating silence as consent is fined under Decree 330/2026.","1al804u1viw":"Orders rise 20% and order value falls 10%. How does revenue change?","2akk0u70m6y":"Up 30%",ayayzsk5bj:nn,mk8ks6vdt0:tn,"2agiff01cll":"1.20 × 0.90 = 1.08.",ubvl0preku:on,"1rgvhqf9umg":"USD 4,200","1m4qu38jcua":"USD 350",o9gaxfaax4:sn,"1cbgp5nxd6c":"USD 3,500","21r0c6lkwd8":"25 × 14 × 12 = 4,200.","684959ti4b":"An option costs VND 9 million and adds VND 1.5 million of gross profit a month. Which sentence serves the boss best?","3xhtq5a9np":'"The data are fascinating, please see 14 charts"',"1c59sg4sbgl":'"Please approve VND 9 million; it pays back in 6 months if the assumption holds"',yggc36rfbt:an,"25oih3nbcgu":'"Profit will grow a lot"',o8qh2d56dv:rn,"16hb7wot6yp":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to go over concepts, draft code or formulas and check spelling. The arguments, figures, choice of model and wording must be your own. At the end state: which tools you used, for what, and what you checked and changed.

## Requirements

A final group paper written in weeks 9 and 10. Write an essay of **3,000 to 4,000 words** with a small BI project *(CLO1, CLO2, CLO3, CLO4)*. Choose **one** of three topics:

- **Topic 1:** What should Pine Leaf do with its online channel, the fastest growing and the thinnest in margin?
- **Topic 2:** Keeping customers at Pine Leaf: choose a model, choose a cut-off, work out the profit and protect customer data.
- **Topic 3:** Assess the use of Power BI in a real organization your group can reach: before and after, cost, who uses it, what has not worked.

**Suggested structure:**

1. **Introduction (10%):** who must decide what, by when.
2. **Data and method (20%):** source, six quality checks, star schema, calculations.
3. **Analysis (35%):** at least four charts or tables of your own and one data mining or regression result (topic 3: interviews with at least two users).
4. **Recommendation (20%):** two options, profit and loss under two cases, how to measure afterwards.
5. **Responsibility and conclusion (15%):** personal data, who might lose out, limits of the work, and 80 words from each member on what to learn next.

**Sources:** at least six in APA 7, including one official document on the tool and one source on data rules in force. Every number in the paper must be reproducible from the attached file.

**Individual contribution:** attach a table of who did which part and for how many hours, signed by all. The syllabus grades the group as one; the table helps the lecturer adjust when contributions differ widely.

> [!TIP] Lock the numbers before writing
> Finish the ten-point checklist in Lesson 6.5 before writing. Changing one number afterwards usually changes five other places.

> [!WARNING] An essay that only lists software features
> Two pages introducing Power BI answer no question. Mention a feature only when it changes the decision in your paper.`,"1d1luhtaihj":"Structure (CLO1)",t56rkxuq83:hn,"1dow93b9b18":"Content of the parts (CLO1, CLO2)","240hpyj238o":"Data checked for quality, a correct model, at least four own charts, one mining or regression result properly evaluated.","1b1v2378tmc":"Argument (CLO2)",qu1mb28fqi:ln,"1ke1gksjr7l":"Conclusion and responsibility (CLO2, CLO4)","1j58jx9mft8":"A workable proposal, two profit cases, personal data risks named, a learning plan from each member.","113dx21cc9l":"Format and citation (CLO3)","129yikcwf1r":"Few errors, at least six sources in APA 7, AI help stated and contributions listed.","13g340eajp":"What does BI mainly help an organization do?","28ig3dxvd8h":"Replace all employees",b5uw9radsh:cn,"2490n9vm3w8":"Make better decisions based on data",e833c0zkyu:dn,h9pxe60u9i:un,"1ekwbdrz3r9":"What is the right order of ETL?","24sepbojmvg":"Load, extract, transform","5vm4p0qqd4":"Transform, load, extract",dgzbvo7zws:mn,"9ki3wkdtz3":"Take from the source, clean, then put into the warehouse.",kk7yjk3oza:pn,"22n2hg2r8ow":"The stores table",dqen3sjsmu:fn,"43pl8rdbuu":"The products table",st0uh81jpt:gn,"1pfq120rono":"You are viewing revenue by quarter and open quarter 3 to see each month. Which OLAP operation is it?",cg9dc587dx:wn,"12zwmvlx1j6":"Backup",puxnlvsdnh:yn,"16rk93fo6de":"Which system suits recording each order at the till?","1qh44m2rgn4":"OLTP handles many small transactions, fast and exact for each line.",c48lmnh89z:bn,"2r2un6bkut":"Compare nine months with nine months: 540 / 500 = 1.08.",wiukqhlawa:vn,"1z9n4kxkk6t":"A measure stores no result; it recalculates whenever the context changes.","1oj0rigtj5k":"Three shops have revenue 100, 200, 700 and profit 40, 60, 140. What is the overall margin?","1lyl6tvw2c8":"240 / 1,000 = 24%. Averaging the three rates gives 30%, which is wrong.","1rvm8dc0wxo":'A file has both "01/11/2026" and "2026-11-01". What should you do before totaling by month?',"1wzgclxp7dg":"Delete every row with a /",exk8owqcqa:kn,wefqdbt7v:An,"1dsuc6zw5ed":"Change all to today's date",o2ohi3zkv2:Tn,"7absoqooa1":"A model is 73% accurate when 73% of customers stay anyway. Which comment is right?",zulwfdrr2h:xn,t8ibh7vdqi:Dn,pc9dxe2eei:Ln,kailsqk4qf:Sn,"2ag3futnc4s":"Compare with a simple baseline and look at recall, since that guess finds no leaver.","2f34wc140q5":"A model flags 60 customers as leaving and is right on 45. In fact 75 left. What is the recall?",v397cjyeqe:Cn,qzykxl9ul2:Nn,eei6xyhjnb:In,"6mpsc4mn58":"Earns VND 0.2","1kg49pxfjyg":"Loses VND 0.7","1f59w0hmxqr":"Breaks even","2cpkdpe3jdl":"4 × 30% = VND 1.2 of gross profit, minus VND 1 of ads leaves VND 0.2.","29etuenjvzx":"When should you think of Spark?","1yewi8wi2hv":"When you want nicer charts","2fsdyz6wppv":"When one machine can no longer hold or process the data in time","1bnkscoycoc":"When a table has 10,000 rows","17acnlq8k7t":"When there is no Internet","1wagbtsde5f":"Splitting work over machines helps only when the data are really large.","22ohoevq4is":"Which chart best shows how revenue changes over 24 months?","12tal25rsg2":"A pie chart",i4ocel8x67:Pn,"1184hs50tp5":"A line chart","1tb3t3j09k0":"A map","1cz5xoghmz":"A line joins points in time and shows trend and season.",di07t4mx27:qn,c75jnhfhcq:On,jnka9iihg2:En,"187xijc82v0":"An apology for lack of time",jz39f0hswy:Rn,"1xvelcpydo5":"Busy people listen best at the start; evidence follows the conclusion.",zgrkuzkh00:Wn,"15evat3zvui":"3 times","21v8q48r711":"6 times",my9vo3qpm3:Mn,kipe5bu881:Bn,"1ntle754c1z":"Describe the table structure, then test the formula against known numbers","17clfm8zj45":"Upload the whole customer file with phone numbers","1og1hfh6wf3":"Use the formula without testing","2dg12iia61i":"Let AI decide for the owner","1d694kqjd6a":"Keep personal data in and always check the result.",rs7ot5ohsa:zn,"24zlmx9f91v":"Give up data analysis","18i70ccpjbu":"Read the official notice and try the replacement on small data","1qxjmaiunwm":"Never update the software again","1aht1dl03kp":"Wait for others to do it","1uvyi8322sf":"Tools keep changing; the habit of checking official sources and testing small lasts.","1va2pd0ctnm":"A shared table has customer groups of 40, 18, 3 and 1 people. Under a minimum of 5 people, how many groups must be dropped or merged?","2d5xfaysbg4":"The groups of 3 and 1 are too small, so individuals are easy to recognize.",mcx1m4n8yg:Vn,hyr4oumy6g:jn,"1wqfkkbk6ju":"Choose the larger number",dg0acptkwa:_n,"27fq7mpwam9":"Compare the definitions, filters and periods of the two",oa82kgs76p:Fn,g4efrsvod6:Un,"4qvisrx1hz":"Welcome to Business Intelligence (079784)!","1oems0ohjj2":"The course has 6 chapters over 10 weeks, follows syllabus 079784 and adds Power BI. Read the study guide, open the dataset page, then go to Chapter 1 to meet Pine Leaf Books. Every tool in the course has a free version. You can ask questions in the Q&A section of each lesson."};export{ne as alfjmjf2lm,Je as apjpbvr5l5,Ae as auhamp6qiw,nn as ayayzsk5bj,de as azsknvf5oe,$e as b2qjueofk1,cn as b5uw9radsh,d as b5vkqjhczg,Ue as beey8t1noj,o as bx4pfhzixf,ye as c2h40rytf8,bn as c48lmnh89z,On as c75jnhfhcq,wn as cg9dc587dx,J as cp1c38dvyc,Ie as czuaqk6ouw,Qn as default,_n as dg0acptkwa,mn as dgzbvo7zws,qn as di07t4mx27,fn as dqen3sjsmu,n as due4c2kl0b,dn as e833c0zkyu,V as ed6gmyxaft,Yn as ee72sdvxc6,In as eei6xyhjnb,H as erl1kdfevh,kn as exk8owqcqa,q as f2g5192d9,C as f4r62yfsok,Re as f6gl9tf2f0,ve as f7ik9v7ptv,m as fck8c3vmr9,le as fhcwuo2uxl,j as fi4tw1nsie,Ye as forew2pnkq,ze as fpq3esekkp,M as fttqnefgph,Un as g4efrsvod6,Ke as gbt16hynnb,E as gja801vwxn,ue as gnw07mzykl,Ge as gqr06tyxjh,Fe as gzkoo1eur,f as h5eetyywqu,Qe as h5l4ic63kk,un as h9pxe60u9i,T as hddo3srnw4,_ as hqh5w2if7g,w as hsk2dqa2fv,be as htb36gyqpy,jn as hyr4oumy6g,O as hz2zptwkgu,a as hz5txf7rkp,Ee as hzha04tb8d,Pn as i4ocel8x67,Le as ifpfnjvn8r,Oe as ik6kineagg,c as irbrxy9g77,Te as is4og9hum9,ke as iz2y4fqekp,F as jlfi5zqm63,En as jnka9iihg2,B as jp6gzl4mi1,pe as jrorn896c6,Rn as jz39f0hswy,X as k1etg428zx,Sn as kailsqk4qf,Pe as kig6n9pd6,Bn as kipe5bu881,pn as kk7yjk3oza,N as l0pndx13ni,re as l2ocnozykq,ae as l2pt3rh2r8,Be as l7walz27wl,Ve as l8xhou1tjs,v as lei8u9ihnd,x as lho6tpkbtl,g as ljo8hw91qa,R as lmzpzsulhl,ee as m755io5gv9,Vn as mcx1m4n8yg,tn as mk8ks6vdt0,Ce as mw0ruulw1r,Mn as my9vo3qpm3,i as n9o8tcl0ob,Tn as o2ohi3zkv2,z as o4dolzjeaw,ge as o7mwk6o9jy,rn as o8qh2d56dv,sn as o9gaxfaax4,Fn as oa82kgs76p,Ze as on3o9wrr15,l as onsxahg6e6,ce as p6u8mjc1x5,Ln as pc9dxe2eei,fe as pp70e5aztp,s as pqd6c2v9nx,yn as puxnlvsdnh,Xe as pwhofo22h1,Y as pzgfyz536h,se as q0m81vw933,he as q5pmblecpi,Xn as qklizygfke,L as qozye67jsa,_e as qte6cylj3f,ln as qu1mb28fqi,Nn as qzykxl9ul2,qe as rq09c0uvks,zn as rs7ot5ohsa,ie as s4cg5db2aq,G as sb0py9zunr,u as sd879xq4kb,oe as sdtujurgfr,$ as seb2bv2u85,en as sppmen096n,He as sptsb9i9fx,gn as st0uh81jpt,hn as t56rkxuq83,Dn as t8ibh7vdqi,Hn as t8l1pvf92y,te as t93pvy1cil,A as tgqood8tut,K as tpljrpj54m,Z as ttea2b9zbk,Ne as tzq9c16cxx,W as u0b1of7v5l,e as u81p6dbxc9,I as u9y914vdt0,on as ubvl0preku,De as umnxifndqo,Cn as v397cjyeqe,P as v7gptvhepv,Gn as v856p9acr8,We as vkllqrtdr9,S as vp5y1kzyak,h as vqp3ckxgob,Me as w7p9ngula5,we as w9yticd2l,An as wefqdbt7v,vn as wiukqhlawa,k as woslg4zrmf,p as wrr7x70869,b as wzflzk71zp,t as x4kw5tdhod,Se as xdivnd2kme,xe as xh2ayyxuq0,y as xs4zghenrn,je as y0eoqlkxd5,D as y1395xptvd,Q as y3a0aozxqh,r as y75m46sh7t,an as yggc36rfbt,U as z3o3kycftg,me as z5zu4hbgdo,Wn as zgrkuzkh00,xn as zulwfdrr2h};

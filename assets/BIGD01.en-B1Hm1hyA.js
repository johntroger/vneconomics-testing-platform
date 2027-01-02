const e=`All the SQL lessons use this dataset. It is a **fictional** online tea and coffee shop, small enough to check by hand. Customers have only codes, with no names or phone numbers.

## 1. The tables

| Table | One row is | Rows | Notes |
| :--- | :--- | :---: | :--- |
| \`customers\` | One customer | 10 | HCM is Ho Chi Minh City, HN is Hanoi, DN is Da Nang |
| \`products\` | One product | 5 | Prices in thousand dong |
| \`orders\` | One order | 24 | July to November 2026 |
| \`order_items\` | One item in one order | 41 | Links to orders and products |
| \`raw_customers\` | One row typed by hand | 12 | Has errors on purpose, for Lesson 2.3 |
| \`sales\` | One order with its amount | 24 | A view calculated from three of the tables |

## 2. How to load it

1. Open [SQLite Online](https://sqliteonline.com/); no sign-up is needed. Choose SQLite if asked.
2. Paste the whole script below and run it.
3. Check with \`SELECT COUNT(*) FROM sales;\`. The result must be 24.

If you close the browser, the data may be lost. Just paste and run the script again. On a computer you can also use any SQLite program.

## 3. The script

\`\`\`sql
CREATE TABLE customers (
  customer_id TEXT PRIMARY KEY, city TEXT, signup_date TEXT, birth_year INTEGER);
CREATE TABLE products (
  product_id TEXT PRIMARY KEY, name TEXT, price INTEGER);
CREATE TABLE orders (
  order_id INTEGER PRIMARY KEY, customer_id TEXT, order_date TEXT, channel TEXT);
CREATE TABLE order_items (
  order_id INTEGER, product_id TEXT, qty INTEGER);
CREATE TABLE raw_customers (
  row_no INTEGER, customer_id TEXT, city TEXT, signup_date TEXT, birth_year INTEGER);

INSERT INTO customers VALUES
 ('C01','HCM','2026-03-02',1998),('C02','HCM','2026-03-15',2001),
 ('C03','HN','2026-04-01',1990),('C04','DN','2026-04-20',1985),
 ('C05','HCM','2026-05-05',2004),('C06','HN','2026-06-11',1995),
 ('C07','HCM','2026-07-01',2000),('C08','DN','2026-07-19',1979),
 ('C09','HN','2026-08-08',2003),('C10','HCM','2026-09-10',1993);
INSERT INTO products VALUES
 ('P1','Coffee',120),('P2','Lotus tea',90),('P3','Cookies',60),
 ('P4','Honey',150),('P5','Bottle',300);
INSERT INTO orders VALUES
 (1,'C01','2026-07-03','Web'),(2,'C03','2026-07-10','Shopee'),
 (3,'C02','2026-07-18','TikTok'),(4,'C04','2026-07-25','Web'),
 (5,'C01','2026-08-02','Web'),(6,'C05','2026-08-09','TikTok'),
 (7,'C06','2026-08-15','Shopee'),(8,'C03','2026-08-21','Shopee'),
 (9,'C07','2026-08-30','TikTok'),(10,'C01','2026-09-05','Web'),
 (11,'C08','2026-09-12','Web'),(12,'C02','2026-09-14','TikTok'),
 (13,'C09','2026-09-22','Shopee'),(14,'C03','2026-10-03','Shopee'),
 (15,'C01','2026-10-08','Web'),(16,'C06','2026-10-16','Shopee'),
 (17,'C05','2026-10-20','TikTok'),(18,'C09','2026-10-29','Shopee'),
 (19,'C01','2026-11-04','Web'),(20,'C03','2026-11-11','Shopee'),
 (21,'C06','2026-11-11','Shopee'),(22,'C02','2026-11-15','TikTok'),
 (23,'C09','2026-11-22','Shopee'),(24,'C01','2026-11-28','Web');
INSERT INTO order_items VALUES
 (1,'P1',2),(1,'P3',1),(2,'P2',1),(2,'P4',1),(3,'P3',2),(4,'P5',1),
 (5,'P1',2),(5,'P3',2),(6,'P3',1),(7,'P1',1),(7,'P3',1),(8,'P2',2),
 (8,'P4',1),(9,'P1',1),(10,'P1',3),(10,'P5',1),(11,'P4',2),(12,'P1',1),
 (12,'P3',1),(13,'P2',1),(14,'P2',2),(14,'P4',1),(15,'P1',2),(15,'P3',1),
 (16,'P1',1),(16,'P2',1),(17,'P3',2),(18,'P2',1),(18,'P4',1),(19,'P1',3),
 (19,'P3',2),(20,'P2',3),(20,'P4',2),(20,'P5',1),(21,'P1',2),(21,'P3',1),
 (22,'P1',1),(23,'P2',2),(23,'P3',1),(24,'P1',2),(24,'P4',1);
INSERT INTO raw_customers VALUES
 (1,'C01','HCM','2026-03-02',1998),(2,'C02',' hcm','2026-03-15',2001),
 (3,'C03','Ha Noi','2026-04-01',1990),(4,'C04','DN','2026-04-20',1985),
 (5,'C05','HCM','05/05/2026',2004),(6,'C06','HN','2026-06-11',1995),
 (7,'C03','HN','2026-04-01',1990),(8,'C07','Hcm ','2026-07-01',2000),
 (9,'C08','DN','2026-07-19',1879),(10,'C09',NULL,'2026-08-08',2003),
 (11,'C10','HCM','2026-09-10',NULL),(12,'C07','Hcm ','2026-07-01',2000);
CREATE VIEW sales AS
SELECT o.order_id, o.customer_id, o.order_date, o.channel,
       SUM(i.qty * p.price) AS amount
FROM orders o
JOIN order_items i ON i.order_id = o.order_id
JOIN products p ON p.product_id = i.product_id
GROUP BY o.order_id;
\`\`\``,t=`> Lesson question: **a job ad says "Excel, SQL, R or Python, Power BI". You have only seven weeks. What should you learn first, and what is each tool for?**

After this lesson, you can choose a tool for the task and run your first SQL statement in a browser *(CLO1, CLO2)*.

## 1. Choose by task

| Tool | Good at | Weak at |
| :--- | :--- | :--- |
| Excel, Google Sheets | Quick looks, small calculations, PivotTables | Hard to repeat, easy to overwrite a cell, row limit |
| SQL | Getting, filtering, joining and summing data in a database | No charts, few statistical functions |
| R | Statistics, charts, models; used by the main textbook | You must get used to writing commands |
| Python | Automation, machine learning, text and images | Needs more programming |
| Power BI, Data Studio | Reports and dashboards that refresh by themselves | Cannot repair data that are wrong at the source |
| Analytic Solver | Optimization, simulation and data mining inside Excel | Paid software with a free trial |

The syllabus mentions Analytics Solver Basic. It is an Excel add-in made by the company Frontline Systems. Its home page offers a 15-day trial. If you have no licence, you can do every lesson here with SQL and R for free. Google's Looker Studio is now called **Data Studio** and has a free version.

> Source: [Frontline Systems](https://www.solver.com/); [Google's Data Studio documentation](https://docs.cloud.google.com/data-studio)

## 2. The learning order for seven weeks

1. **Weeks 1 and 2:** basic SQL and data cleaning. Analysts spend much of their time here.
2. **Weeks 2 and 3:** charts, summaries and business metrics.
3. **From week 4:** R for regression, clustering, forecasting and testing models.

## 3. Run your first statement

Open [SQLite Online](https://sqliteonline.com/). It runs in your browser with no sign-up. Paste the whole script from **Practice dataset** (in the Overview) and run it. Then clear the box and run this statement:

\`\`\`sql
SELECT customer_id, city, signup_date
FROM customers
LIMIT 3;
\`\`\`

\`\`\`text
customer_id  city  signup_date
C01          HCM   2026-03-02
C02          HCM   2026-03-15
C03          HN    2026-04-01
\`\`\`

If you see these three rows, you are ready. Results printed by the computer use a dot for decimals.

> [!EXAMPLE] Example 2: Three requests, three tools
> **The boss needs this week's revenue in 5 minutes:** Excel.
> **Every morning you need a list of customers with no purchase for 90 days, from the sales system:** SQL, because the same statement runs again every day.
> **You want to know how much more revenue extra advertising brings:** R, because you need regression and a prediction interval.`,n="What does predictive analysis answer?",o="What should we do?",a="What is EDA?",s="Veracity means trustworthiness, for example whether there are fake reviews or duplicate accounts.",r="Which of these is unstructured data?",i="Customer comments on social media",h="A staff attendance table",l="Prescriptive",d='A "why" question looks for the cause of something that already happened, which is diagnostic analysis.',c="Which job fits SQL best?",u="Writing thank-you letters to customers",m="Getting a list of customers with no purchase for 90 days from the database every morning",p="A survey has 1 million answers, all from users of one shopping app. Which conclusion is right?",g="A large sample reduces random error but does not repair the bias of asking only one group.",f="Five orders are worth (thousand dong) 100, 120, 130, 150, 900. Which number best describes a typical order?",y="The mean, 280",w="The maximum, 900",b="The median, 130",v="The total, 1,400",k="One large order is not a trend. Learn why it was placed before changing the plan, and do not delete real data.",T="The first quartile is 100 and the third is 200. By the box rule, which value is an outlier?",A=`> Lesson question: **a customer table says "HCM", " hcm" and "Hcm ". For you this is one city. How many is it for a computer?**

After this lesson, you can find six common kinds of data errors, fix them with SQL and keep a cleaning log *(CLO2, CLO4)*.

## 1. Six kinds of errors

The table \`raw_customers\` has 12 rows and contains all six kinds on purpose:

| Error | Example in the table | What to do |
| :--- | :--- | :--- |
| Duplicates | Customer C07 appears twice | Keep one row |
| Inconsistent spelling | " hcm", "Hcm ", "Ha Noi" and "HN" | Trim spaces, change to one code |
| Missing data | C09 has no city | Ask again, or keep NULL and note it |
| Wrong format | C05's date is written 05/05/2026 | Change to year-month-day |
| Impossible value | C08 was born in 1879 | Check the original record |
| Conflict between tables | A customer has orders but is not on the list | Compare customer codes |

## 2. Find first, fix later

Counting by group is the quickest way to see inconsistent spelling:

\`\`\`sql
SELECT '[' || city || ']' AS city_text, COUNT(*) AS n
FROM raw_customers
GROUP BY city
ORDER BY n DESC, city_text;
\`\`\`

\`\`\`text
city_text  n
[HCM]      3
[DN]       2
[HN]       2
[Hcm ]     2
NULL       1
[ hcm]     1
[Ha Noi]   1
\`\`\`

The square brackets let you see extra spaces. Three cities have turned into six spellings, plus one empty cell. Next, find duplicated customers:

\`\`\`sql
SELECT customer_id, COUNT(*) AS n
FROM raw_customers
GROUP BY customer_id
HAVING COUNT(*) > 1;
\`\`\`

\`\`\`text
customer_id  n
C03          2
C07          2
\`\`\`

## 3. Fix a copy

Do not edit the original table. Create a new one so you can always go back:

\`\`\`sql
CREATE TABLE clean_customers AS
SELECT customer_id,
       CASE
         WHEN UPPER(TRIM(city)) = 'HCM' THEN 'HCM'
         WHEN UPPER(TRIM(city)) IN ('HN', 'HA NOI') THEN 'HN'
         ELSE UPPER(TRIM(city))
       END AS city,
       CASE
         WHEN signup_date LIKE '__/__/____'
         THEN SUBSTR(signup_date, 7, 4) || '-' || SUBSTR(signup_date, 4, 2)
              || '-' || SUBSTR(signup_date, 1, 2)
         ELSE signup_date
       END AS signup_date,
       CASE WHEN birth_year BETWEEN 1920 AND 2012 THEN birth_year END AS birth_year
FROM raw_customers
GROUP BY customer_id;

SELECT * FROM clean_customers;
\`\`\`

\`\`\`text
customer_id  city  signup_date  birth_year
C01          HCM   2026-03-02   1998
C02          HCM   2026-03-15   2001
C03          HN    2026-04-01   1990
C04          DN    2026-04-20   1985
C05          HCM   2026-05-05   2004
C06          HN    2026-06-11   1995
C07          HCM   2026-07-01   2000
C08          DN    2026-07-19   NULL
C09          NULL  2026-08-08   2003
C10          HCM   2026-09-10   NULL
\`\`\`

The result has 10 customers, exactly the number of different customer codes. The birth year 1879 is now empty, because we know it is wrong but do not know the right value yet.

Note: SQLite lets you group by customer code without summarizing the other columns, and it takes the values of one row in each group. Many other systems report an error. This is safe only when the duplicate rows are already identical, as they are here.

> [!EXAMPLE] Example 3: Same code, different content
> Customer C03 has two rows, one with "Ha Noi" and one with "HN". After you make the spelling the same, the rows are identical, so removing one is safe. If one row said "HN" and the other "DN", **you must not just pick one**: the customer may have moved, and you need to ask which row is newer.

> [!TIP] The cleaning log
> For every fix, write four things: what error, how many rows, how you fixed it, and who decided. Other people can then check your work, and next month you can repeat it in minutes.`,C=`> Lesson question: **you have revenue for three channels over five months. Pie, bar or line chart?**

After this lesson, you can name charts and choose one by what you want the reader to see *(CLO1, CLO2)*.

## 1. Start from the question

| You want to show | Good chart | Example |
| :--- | :--- | :--- |
| Compare groups | Bars, vertical or horizontal | Revenue by channel |
| Change over time | Line | Revenue by month |
| Distribution of one variable | Histogram, boxplot | Order amounts |
| Relation between two numbers | Scatter plot | Advertising and revenue |
| Shares of a total | 100% bar, or a pie with 2 to 3 parts | Channel shares |
| Two categories at once | Heatmap | Orders by hour and weekday |

Our eyes compare **length** and **position** much better than **angle** and **area**. That is why bars and lines usually beat pie charts.

## 2. Try it in R

These lines draw two charts with the shop's data. You can run them in R on your computer or in an online R service.

\`\`\`r
revenue <- c(Jul = 960, Aug = 1050, Sep = 1230, Oct = 1200, Nov = 2400)
channel <- c(Web = 3090, Shopee = 3030, TikTok = 720)
plot(revenue, type = "b", ylim = c(0, 2500), xaxt = "n", xlab = "Month")
barplot(sort(channel), horiz = TRUE, xlab = "Revenue (thousand VND)")
\`\`\`

> [!EXAMPLE] Example 4: Three channels over five months
> **"Which channel is growing?":** three lines on one time axis.
> **"Which channel is the largest over five months?":** three sorted horizontal bars: Web 3,090, Shopee 3,030, TikTok 720.
> Five pie charts side by side force the reader to compare angles across pictures, which is easy to get wrong. Web and Shopee differ by only 60, almost invisible in a pie.

## 3. Four steps to a readable chart

1. **The title states the finding:** "November revenue doubled" is better than "Revenue by month".
2. **Give the unit** and the period.
3. **Sort** the bars from large to small, unless there is a natural order such as months.
4. **Fewer colors:** one strong color for what matters, grey for the rest. Do not rely on red and green alone, because many people cannot tell them apart.

> [!TIP] The five-second test
> Show a friend your chart for five seconds, then cover it. If they can say the main point, the chart works. If they only remember the colors, draw it again.`,x=`> Lesson question: **a bar chart shows product A three times as tall as product B. The real numbers are 520 and 460. What happened?**

After this lesson, you can spot misleading charts and sketch a dashboard that serves a decision *(CLO1, CLO3, CLO4)*.

## 1. Four ways a chart misleads

- **A cut vertical axis.** If the axis starts at 430, bar A is 90 tall and bar B is 30, three times as tall. Starting at 0, A is only about 13% larger. Bar charts must start at 0.
- **Two vertical axes.** By stretching one axis you can make almost any two lines look related.
- **A convenient period.** November against October is up 100%, but against the same month last year it may look very different.
- **Hidden sample size.** "50% of customers are happy" may mean 1 of 2 people.


## 2. A good dashboard serves a decision

A **dashboard** is one page with the metrics you follow regularly. Before you draw it, answer three questions: **Who** looks at it? **How often**? When a number is bad, **what do they do**?

1. **Top row:** 3 to 5 key metrics, each with something to compare to.
2. **Middle:** the trend of the most important metric over time.
3. **Bottom:** the breakdown by channel, product or region, to find causes.
4. **Corner:** last update, data source and metric definitions.

> [!EXAMPLE] Example 5: The shop owner's page
> **Who and when:** the owner, every Monday morning.
> **Top row:** weekly revenue, number of orders, average order value, compared with the average of the last four weeks.
> **Action tied to a number:** if TikTok orders fall two weeks in a row, review the videos before raising the budget.

## 3. Why is data exploration hard in real life?

- **Each department has its own definition.** Sales counts revenue at the order, accounting at the payment. Agree on the definition before you compare.
- **Data are scattered** across many files and owners.
- **Too many metrics.** Cut the data in enough ways and you will find a "discovery" that is pure chance. Treat it as a hypothesis and test it on new data.
- **Privacy.** Not every column you have is a column you may use (Lesson 6.4).

> [!TIP] Vietnam perspective: two correct numbers about e-commerce
> According to Metric, in the first 9 months of 2026 sales on the four big platforms rose 44.47% while the number of items sold rose only 12.46%. Drawing just one of the two tells half the story. Side by side, they show that the average price per item sold was about 28% higher.
> Source: [Doanh nhan Phap luat, 28/10/2026](https://doanhnhan.baophapluat.vn/thuong-mai-dien-tu-viet-nam-dat-442-000-ty-dong-sau-9-thang-cuoc-dua-dang-chuyen-sang-hang-gia-tri-cao.html)


## Exercises and self-check

1. Rewrite "Does our advertising work?" as a measurable question with all four parts.
2. Write SQL for Shopee orders above 300 thousand dong, newest first. How many orders do you get?
3. Which chart shows whether order amounts are skewed?

> **Answers:** **(1)** For example: "In November, was the advertising cost per new order on TikTok lower than in October?" **(2)** The condition is \`channel = 'Shopee' AND amount > 300\`, plus \`ORDER BY order_date DESC\`. There are 3 orders: 20, 14 and 8. **(3)** A histogram or a boxplot.`,E="The four parts of a measurable question",S="The chart for change over time",L="What is the first step of the six-step analysis model?",q="Buy software",I="State the decision to be made",N="WHERE keeps rows that meet the condition. ORDER BY sorts and LIMIT caps the number of rows.",O="You want to see how revenue changes over 12 months. Which chart is best?",W="A boxplot",R="Because SQL does not allow you to change old tables",P="SQL can change a table, but if you edit the original you cannot go back.",D="Bar X is 4 times as tall as bar Y, although X is only about 18% larger",M="Bar X is 2 times as tall as bar Y, although the shops are equal",z="The visible bars are 100 - 80 = 20 and 85 - 80 = 5, a ratio of 4. In fact 100 / 85 ≈ 1.18.",j="Check the source to see which row is newer, then write it in the cleaning log",B=`> Lesson question: **you have 9 customers who have bought and 3 gift vouchers. Who should get them for the best effect?**

After this lesson, you can calculate RFM in SQL, segment customers and state the limits of descriptive analysis for prediction *(CLO1, CLO2, CLO3)*.

## 1. Three numbers about a customer

- **R (Recency):** days since the last purchase. Smaller is better.
- **F (Frequency):** orders in the period. Larger is better.
- **M (Monetary):** total amount spent. Larger is better.

With 1/12/2026 as the reference date, one query gives all three:

\`\`\`sql
SELECT customer_id,
       CAST(JULIANDAY('2026-12-01') - JULIANDAY(MAX(order_date)) AS INTEGER) AS r_days,
       COUNT(*) AS f_orders,
       SUM(amount) AS m_amount
FROM sales
GROUP BY customer_id
ORDER BY m_amount DESC;
\`\`\`

\`\`\`text
customer_id  r_days  f_orders  m_amount
C01          3       6         2490
C03          20      4         1770
C06          20      3         690
C09          9       3         570
C02          16      3         420
C08          80      1         300
C04          129     1         300
C05          42      2         180
C07          93      1         120
\`\`\`

## 2. From numbers to segments

Large datasets usually give each metric a score from 1 to 5. With 9 customers, simple limits are enough: "recent" means within 30 days and "frequent" means 3 orders or more.

| Segment | Signs | Customers | What to do |
| :--- | :--- | :--- | :--- |
| Best customers | Recent, frequent, over 1,000 spent | C01, C03 | Say thanks, offer early access; no discount needed |
| Regular customers | Recent, 3 orders or more, moderate spending | C02, C06, C09 | Suggest bundles to raise the order value |
| Cooling customers | Over 30 days without buying, 2 past orders | C05 | A gentle reminder, ask why |
| One-time customers | Over 60 days without buying, only 1 order | C04, C07, C08 | Try one come-back offer and measure it |

> [!EXAMPLE] Example 4: Who gets the three vouchers?
> Giving them to C01, C03 and C06 because they spend the most sounds reasonable. But they bought within the last 20 days and may buy again without a gift. A voucher adds more value where it **changes behavior**, for example C04, C07 and C08, who stopped buying more than 60 days ago.
> **Conclusion:** this is only a hypothesis. To be sure, send it to half of the group and compare with the other half (Lesson 5.3).

## 3. From description to prediction

RFM is descriptive: it tells you about the past. When you say "C04 will not come back", you have moved to prediction. You must add three things:

1. **Define the outcome:** "leaving" means no purchase in the next 60 days.
2. **Past data with known answers:** RFM up to 1/9, and whether each customer bought in the 60 days after.
3. **A way to measure error** on customers not used to build the model.

> [!TIP] Start with a simple rule
> The rule "more than 60 days without buying means at risk" is easy to understand and works today. A complex model is only worth building if it beats this rule on new data.

**Practise on real data:** the [UCI Online Retail](https://archive.ics.uci.edu/dataset/352/online+retail) set has 541,909 transaction rows from an online gift shop in the UK, from 1/12/2010 to 9/12/2011, free to use under the CC BY 4.0 licence. When you clean it, check rows with no customer code and cancelled invoices.

> Source: [UCI, Online Retail](https://archive.ics.uci.edu/dataset/352/online+retail)

## Exercises and self-check

1. August revenue is 1,050 and July is 960. Find the growth.
2. Write SQL for revenue by month. Hint: \`SUBSTR(order_date, 1, 7)\`.
3. A customer has R = 5, F = 1, M = 900. Which segment in the table fits? What would you do?


> **Answers:** **(1)** 9.4%. **(2)** \`SELECT SUBSTR(order_date, 1, 7) AS month, SUM(amount) AS revenue FROM sales GROUP BY month;\` **(3)** None fits: this is a new customer with a large first order. Add a "promising new customers" segment and work toward a second order. A segment table always needs changes when new cases appear.`,_="A metric tied to a goal, with a responsible person",H="Average order value = revenue / orders",F="Collects rows into groups for sums, counts and averages",U="Total amount spent",$="Number of orders in the period",Y="SELECT, because it is the column you want",G="ORDER BY, because you need to sort",Q="How much prices rose",V="How much profit rose",X="How much the number of customers rose",J="When one metric is the only target, people optimize the number and not the real result. Add a balancing metric such as the return rate.",K="Last month: 200 orders, 300 thousand dong on average. This month: 220 orders, 270 thousand on average. How did revenue change?",Z="No change",ee="Down 1%",te="Send it to nobody, because both have bought",ne=`> **AI use level: AI-1 (AI-assisted).** Your group may use AI to explain errors in statements and to comment on wording. The business questions, cleaning decisions and conclusions must be your own. State clearly: which tools you used, for what, and what you checked and changed.

## Requirements

Groups of 3 to 5, weeks 2 to 4. Topic **From a raw table to a dashboard**: turn a dirty dataset into one page that helps a business owner decide *(CLO1, CLO2, CLO3, CLO4)*:

1. **Choose the data:** an open dataset with 500 rows or more (suggestion: UCI Online Retail), or data from a shop that has given written permission and removed personal information.
2. **Write one decision sentence and three measurable questions** with the four parts from Lesson 2.1.
3. **Clean a copy** and hand in the cleaning log: what error, how many rows, how you fixed it, who decided.
4. **Write at least 5 SQL statements**, including one GROUP BY, one HAVING and one JOIN. If the data come in one table, split it into two.
5. **Build a one-page dashboard** with 3 to 5 metrics and 2 to 3 charts, in Excel, Data Studio, Power BI or R.
6. **Conclude:** three answers to the three questions, and one thing the owner should do next week.

**Hand in:** a report of 3 to 4 pages, a file of SQL that runs, the cleaning log and the dashboard.

**Work table:** write who did what. Each person rates themselves and the others for attitude and contribution of ideas.

> [!WARNING] Before you hand it in
> Ask someone from another group to run all your statements on the original data. If the numbers differ, find out why before you hand it in. Make sure no names, phone numbers or addresses remain.`,oe="Discussion and data work (CLO1, CLO2)",ae="The cleaning log gives a reason for each decision; the SQL runs, uses GROUP BY, HAVING and JOIN, and does not count twice.",se=`> Lesson question: **revenue over twelve months grew steadily from 80 to 116 million dong and then jumped to 150 in the last month. Should the forecast for month 13 be 150, 125 or 120?**

After this lesson, you can make forecasts in three simple ways, measure the error and choose the one with the smaller error on past data *(CLO1, CLO2)*.

## 1. Four parts of a time series

- **Trend:** long-term rise or fall.
- **Seasonality:** repeats on a fixed cycle, such as Tet, weekends or back-to-school.
- **Cycle:** rises and falls over years with the economy, with no fixed length.
- **Random:** the rest, which cannot be predicted.

## 2. Three simple forecasts

- **Naive:** next month equals this month. This is the baseline every other method must beat.
- **3-month moving average (MA3):** the mean of the last three months. It smooths noise but reacts slowly.
- **Exponential smoothing:** mix the latest real value with the old forecast using $\\alpha$ between 0 and 1. A larger $\\alpha$ trusts the new value more.

$$F_{t+1} = \\alpha \\, y_t + (1 - \\alpha) \\, F_t$$

Revenue for 12 months (million dong, made up): 80, 84, 90, 88, 95, 100, 97, 104, 110, 108, 116, 150.

> [!EXAMPLE] Example 4: Forecasting month 13
> **Naive:** 150.
> **MA3:** (108 + 116 + 150) / 3 = 124.7.
> **Exponential smoothing,** $\\alpha = 0.3$**, starting from** $F_1 = 80$: 119.7.
> The three numbers differ by 30 million because each method trusts month 12 to a different degree. The business question is: is 150 a lasting jump or just one Tet season?

## 3. Measure the error, then choose

Pretend you are in the past, forecast each month and compare with the real value. Two common measures:

$$MAE = \\frac{1}{n}\\sum \\left\\lvert y_t - F_t \\right\\rvert \\qquad MAPE = \\frac{100\\%}{n}\\sum \\left\\lvert \\frac{y_t - F_t}{y_t} \\right\\rvert$$

| Method (months 4 to 12) | MAE | MAPE |
| :--- | :---: | :---: |
| Naive | 8.2 | 6.8% |
| MA3 | 10.1 | 8.5% |
| Exponential smoothing, $\\alpha = 0.3$ | 13.3 | 11.4% |
| Exponential smoothing, $\\alpha = 0.8$ | 8.2 | 6.7% |

When data trend upward, methods with a "long memory" lag behind. The naive method is almost as good as the best one, which is why you must always compare with it. MAPE is easy to understand because it is a percentage, but it fails when real values can be 0.

> [!TIP] Vietnam perspective: international visitors and seasonality
> According to the National Statistics Office, Vietnam received about 1.77 million international visitors in September 2026, down 11.3% from August. By November it was 2.02 million. If you look only at September you raise a false alarm: compared with the same month a year earlier, September was still up 16.1%. For seasonal data, a good baseline is **the same month last year**.
> Source: [9-month report](https://www.nso.gov.vn/du-lieu-va-so-lieu-thong-ke/2026/10/bao-cao-tinh-hinh-kinh-te-xa-hoi-quy-iii-va-9-thang-nam-2026/); [11-month report](https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/); [Forecasting: Principles and Practice](https://otexts.com/fpp3/)


## Exercises and self-check

1. The regression is $\\hat{y} = 12 + 3x$, with $x$ from 1 to 10. Predict for $x = 6$. Should you use it for $x = 40$?
2. A model flags 80 transactions; 20 are real fraud. There are 25 fraud cases in total. Find precision and recall.
3. The last three months sold 90, 100, 110. Find the naive forecast and the MA3.


> **Answers:** **(1)** 30; no, because 40 is far outside the data. **(2)** Precision 20/80 = 25%, recall 20/25 = 80%. **(3)** Naive 110, MA3 100. The series is rising, so MA3 may be too low.`,re="Finding structure in data with no answers, such as clustering",ie="Linear regression",he="Moving average",le="The outcome is a label (leave, stay) and past data have the answers.",de="Zero",ce="60% and 75%",ue="Only 2% of transactions are fraud. A model has 98% accuracy but catches no fraud. What do you tell your boss?",me="Fraud of 2% is too small to matter",pe='Always guessing "normal" is also right 98% of the time. When a label is rare, look at recall and precision.',ge='A model labels a client "at risk of not repaying". What is the most ethical way to act?',fe=`> Lesson question: **a student memorizes the answers to an old exam and gets 10 out of 10 when repeating it. What does that say about the next exam?**

After this lesson, you can split data into training and test sets, and recognize overfitting and data leakage *(CLO1, CLO2)*.

## 1. Do not grade with the exam you studied

A model must be right about cases it **has not seen**. So we split past data into two parts:

- The **training set**, usually 70 to 80%: used to build the model.
- The **test set**, the other 20 to 30%: put away and opened only to give the score.

**Overfitting** means the model remembers even the noise in the training data. The sign is clear: a very small error on the training set and a large one on the test set. The opposite, **underfitting**, means the model is too simple and is wrong on both.

## 2. See overfitting in a small example

Seven training points lie close to a straight line. We try a line (degree 1) and then curves that bend more and more (up to degree 6), and measure RMSE, the square root of the mean squared error:

\`\`\`r
train <- data.frame(x = 1:7, y = c(12, 15, 14, 19, 18, 23, 22))
test  <- data.frame(x = c(1.5, 3.5, 5.5, 8), y = c(13, 17, 20, 26))
rmse  <- function(m, d) sqrt(mean((d[["y"]] - predict(m, d))^2))
result <- sapply(c(1, 3, 6), function(k) {
  m <- lm(y ~ poly(x, k), data = train)
  c(degree = k, train = rmse(m, train), test = rmse(m, test))
})
round(t(result), 2)
\`\`\`

\`\`\`text
     degree train  test
[1,]      1  1.33  0.68
[2,]      3  1.29  1.83
[3,]      6  0.00 94.54
\`\`\`

> [!EXAMPLE] Example 1: Reading the error table
> The degree-6 curve goes exactly through all seven points, so its training error is 0. On new data its error is 94.54, while the straight line has only 0.68. At x = 8 alone, the degree-6 curve predicts about -163 while the real value is 26.
> **Conclusion:** always report the test error, and prefer the simple model when results are similar.

## 3. Data leakage

**Data leakage** happens when the model sees information that is not available in real use. The test results then look better than they are. Three common kinds:

1. **A column that comes after the outcome:** call duration in the Bank Marketing data (Lesson 2.1), or "account closing date" when you predict who will leave.
2. **Mixing up time:** using October to predict September. With data over time, train on the past and test on the later part.
3. **The same customer in both sets:** the model recognizes the customer instead of learning the pattern.

> [!WARNING] Too good means check again
> A business model that is 99% right on the first try usually has a leak. Before you celebrate, ask about every column: "At the moment I must predict, do I already know this value?"

With little data, people use **cross-validation**: split the data into 5 parts, keep one part for testing in turn, and average the 5 scores.

> Source: [An Introduction to Statistical Learning (free to read)](https://www.statlearning.com/); [nlpred package documentation, CRAN](https://search.r-project.org/CRAN/refmans/nlpred/html/bank.html)`,ye="To score the model on data it has never seen",we="Small training error, large test error",be="The model uses information not available at prediction time",ve="The six phases of CRISP-DM",ke="Business understanding, data understanding, preparation, modelling, evaluation, deployment",Te="The cost and benefit of each decision",Ae="Data preparation",Ce="From the start, to build the model",xe="If you build with the test set, the score no longer shows how the model does on new data.",Ee="A, because complex models are always better",Se="You predict whether an order will be cancelled at the moment it is placed. Which column causes leakage?",Le="The time of the order",qe="The expected profit is p × 0.2 × 400 - 40 = 80p - 40, which is above 0 when p > 50%.",Ie="An A/B test shows a difference of 1.6 percentage points with a 95% confidence interval from -0.3 to 3.5. Which conclusion is right?",Ne="The new version is surely 1.6 points better",Oe="The new version is surely worse",We="Spend the first two weeks only choosing software",Re="Technical support (CLO2)",Pe="R or SQL that runs again, charts made by the group, a smooth presentation.",De="10 minutes, within 1 minute either way.",Me="The share of orders with both A and B",ze="Why label a sample yourself when you use AI?",je="How do you check whether a model is fair?",Be="Scaling",_e="It does not count as consent",He="It counts as consent for old customers",Fe="The lift of A and B is 0.6. What does that suggest?",Ue="60% of orders have both A and B",$e="A causes customers to buy B",Ye="Because AI cannot write numbers",Ge="Because SQL always gives higher revenue",Qe="Because AI can make up a number, while SQL can be run and checked",Ve='Of 200 orders, 50 have tea, 40 have honey and 25 have both. What is the lift of "tea leads to honey"?',Dt="0.5",Mt="2.5",Xe="Confidence = 25/50 = 50%. Honey is in 40/200 = 20% of orders. Lift = 50 / 20 = 2.5.",Je="Your boss wants to use phone numbers bought from a stranger for advertising. What should you do?",Ke="Rename the file and use it",Ze="Many attempts easily produce coincidences. New data separate a real pattern from luck, and stating the number of attempts is honest.",et="An instalment model approves 70% of city customers but only 30% of rural ones, although their ability to pay is similar. What should you do first?",tt="Leave these numbers out of the report",nt="Structure",ot="Every claim has data; evidence against the recommendation is considered; correlation is not taken for cause.",at="Answers the three questions, gives a workable recommendation and a test plan, follows personal data rules.",st="Format and references",rt="Clean layout, charts with units, at least 5 real sources in one citation style.",it="Descriptive analysis sums up existing data. The other three ask why, what next and what to do.",ht="What do we call a place that keeps raw data of every form, including images and text?",lt="Data warehouse",dt="Date of birth",ct="The median is always calculated wrongly",ut="The mean counts only rich people",mt="You need a total for each group, so use SUM and GROUP BY channel.",pt="Turn the amounts into words",gt="Overfitting",ft="Sales and accounting report two different revenue figures for the same month. What should you do first?",yt="Choose the higher figure",wt="Delete the data for that month",bt="To give the file more rows",vt="COUNT(city) is 20 and some customer codes are repeated",kt="COUNT(city) is 480 and some customer codes are repeated",Tt="Up 5%",At="Up 45%",Ct="95; no, because 50 is outside the data",xt="35; no, because 50 is outside the data",Et="Is our promotion interesting?",St="How can we sell more?",Lt="It has a metric, a group, a period and a comparison.",qt="0.3 × 0.1 × 500 = 15 < 20. The break-even point is 40%.",It="A lift above 1 shows the items go together, but the effect of a suggestion must be measured with a test.",Nt="About 5%, although this year's bar looks twice as tall",Ot="1,000 / 950 ≈ 1.053. The visible bars are 50 and 100, so it looks like double.",Wt="Decisions may already rest on wrong numbers. Honesty and an early correction limit the harm, and the original lets you redo the work.",Rt="You use a public AI tool to analyze customer reviews. What is the most responsible way?",Pt="VNEconomics Editorial Board",zt={"12hj2l0kak6":`## 1. What will this course help you do?

After the course you can **turn a business question into a data question, get and clean the data yourself, run simple models and recommend a decision with evidence**. You also know when not to trust a number and when you are not allowed to use the data.

The course follows the syllabus **Big Data Analytics in Business (079781)**, 3 credits, **150 hours**: 60 guided hours and 90 hours of self-study over 7 weeks. You need no programming experience. If you have studied probability and statistics, Chapters 4 and 5 will be easier.

**Books in the syllabus:**

- Nguyen Van Tuan (2024), *Data Analysis with R*, Ho Chi Minh City General Publishing House. This is the main textbook.
- Albright, Winston (2019), *Business Analytics: Data Analysis & Decision Making*, Cengage. Further reading on forecasting and decisions.
- Palmatier, Sridhar (2021), *Marketing Strategy: Based on First Principles and Data Analytics*, Bloomsbury. Further reading on customer segments.
- Le Van Phung (2018), *Relational Databases and Analysis-Design Technology*, Information and Communications Publishing House. Further reading for SQL.
- Jovan Pehcevski (editor, 2019), *Big Data Analytics: Methods and Applications*, Arcler Press. Further reading on big data.

**What our editors added.** The syllabus asks for SQL, data cleaning and professional ethics in its outcomes, but the chapter list has no lesson for them. The course adds: SQL (Lessons 2.2, 3.2), data cleaning (2.3), misleading charts (2.5), testing models (4.2, 5.1), A/B tests (5.3), generative AI (6.3) and data law (6.4).

The lessons, examples and questions were **written by our editors** and do not copy the books. The shop in the practice dataset is fictional. Data marked "made up" are invented; real data always have a source.

## 2. How should you study each lesson?

1. **Read the lesson question** and write your own answer before you study.
2. **Watch the video.** The videos are made by outside lecturers and channels (mostly in Vietnamese); some terms and software may differ from the lesson.
3. **Type every statement yourself**; do not just read. Once it runs, change one condition and guess the result before you run it again.
4. **Use the flashcards** right after the lesson, then after one day and after four days.
5. **Do the exercises and the quiz.** Below 70%, read the explanations and try again.

**7-week plan:** one chapter a week in weeks 1 to 6 (15 hours each). Week 7 has 60 hours for practice and the group essay. Do not leave everything to week 7: Assignment 1 starts in week 2 and Assignment 2 in week 5.

## 3. Assessment

| Component in the syllabus | Weight | On this platform |
| :--- | :---: | :--- |
| Group work | 30% | Assignment 1: From a raw table to a dashboard |
| Group presentation | 20% | Assignment 2: One prediction, one decision |
| Group essay | 50% | Assignment 3: How do data help a business decide? |

Your total **on this platform** has: quizzes 30%, assignments 50% and lesson completion 20%. The quizzes are for self-checking and are not in the syllabus. If you take this course at the university, your lecturer decides the official grade with the table above. The syllabus requires **at least 80%** attendance and 4.0 out of 10 to pass. The open course certificate also needs at least 80% of the lessons and a score of 4.0.

## 4. Four habits of a good analyst

- **Ask first, calculate later.** Whose decision will this result change?
- **Count the rows** before and after every cleaning step and every join.
- **Compare with a baseline.** A number alone says nothing.
- **Protect the people behind the data.** Every row is a person.`,a4vwmchm34:e,"1pjkxfl6bnd":"You can read all of [R for Data Science](https://r4ds.hadley.nz/) online for free. Match its part on visualization with Lesson 2.4, data transformation with Lesson 3.2 and tidying with Lesson 2.3. The book uses the tidyverse packages, while the examples in this course use base R so that you do not have to install anything extra. To try R without installing it, look for an online R service; to install it, download R from the official R project site.","4ffyap3rg7":`> Lesson question: **a shop's revenue doubled in November. The owner asks you "why" and "what should we do in December". Which types of analysis do you need?**

After this lesson, you can tell data, information and insight apart, and name the right type of analysis for a business question *(CLO1, CLO3)*.

## 1. From numbers to decisions

- **Data** are single records: "order 20, on 11/11, 870 thousand dong".
- **Information** is data arranged to answer a question: "November revenue was 2,400 thousand dong".
- An **insight** makes you act differently: "more than one third of November revenue came from a single order, so it is not a trend yet".

**Business analytics** uses data, statistics and software to make better decisions. The goal is a decision. A beautiful chart that changes nothing has no value yet.


## 2. Four types of analysis

| Type | Question | Example in the shop | What you need |
| :--- | :--- | :--- | :--- |
| **Descriptive** | What happened? | Revenue by month and by channel | Clean data, SQL, charts |
| **Diagnostic** | Why did it happen? | Did November grow because of more orders or bigger orders? | Break down, compare, form hypotheses |
| **Predictive** | What may happen? | Which customers may stop buying? | Past data, a model, a way to measure error |
| **Prescriptive** | What should we do? | Who should get an offer for the best profit? | Predictions, costs, limits, experiments |

The four types build on each other. If the description is wrong, the prediction is wrong too. The later chapters follow this order: Chapters 2 and 3 cover cleaning, charts and description; Chapters 4 and 5 cover prediction; Chapter 6 covers data mining and responsibility.

> [!EXAMPLE] Example 1: November revenue doubled
> The practice shop in this course sold 1,200 thousand dong in October and 2,400 thousand in November.
> **Descriptive:** up 100%.
> **Diagnostic:** the number of orders only rose from 5 to 6, but one order on 11/11 was worth 870 thousand dong, about 36% of the month. Revenue grew mainly because orders were bigger.
> **Prescriptive:** do not double the stock for December yet. Ask that customer what the order was for, then decide.

> [!TIP] A tip for asking questions
> Before you open a spreadsheet, write one sentence: "If the result is A, I will do X; if it is B, I will do Y". If you cannot write it, you do not have a business question yet.`,"12vcxkbbo7b":`> Lesson question: **in the first nine months of 2026, shoppers on four e-commerce platforms in Vietnam bought more than 3 billion products. Why can't an Excel sheet hold those transactions, and does a small shop need "big data"?**

After this lesson, you can explain five features of big data, tell a data warehouse from a data lake, and know when you do not need big data *(CLO1)*.

## 1. The five Vs

| V | Meaning | Example |
| :--- | :--- | :--- |
| Volume | Very large amount | Billions of items sold on platforms |
| Velocity | Speed of creation and processing | A bank must warn about fraud the moment you press "transfer" |
| Variety | Many different forms | Orders, photos, comments, locations |
| Veracity | How trustworthy it is | Fake reviews, duplicate accounts |
| Value | Value when used | Less unsold stock, less fraud |

Excel has at most 1,048,576 rows on one sheet. That is plenty for a small shop but far too few for billions of transactions. An easy definition: **data are "big" when your usual tools can no longer store and process them in time**.

## 2. Three forms of data

- **Structured:** fits in rows and columns, like an order table. SQL queries it quickly.
- **Semi-structured:** has labels but is uneven, like JSON files from an app.
- **Unstructured:** text, images, sound, video. You must process it before analysis (see Lesson 6.3).

## 3. Where are data kept and processed?

- An **operational database** records each transaction of the day, for example the sales software.
- A **data warehouse** collects cleaned data from many sources in tables, for reporting.
- A **data lake** keeps raw data of every form. It is cheap and flexible, but it becomes a "swamp" if nobody documents it.
- **Distributed processing** splits the work across many machines. [Apache Hadoop](https://hadoop.apache.org/) and [Apache Spark](https://spark.apache.org/) are two well-known open-source projects for this.

The idea of distributed processing is simple. One person counting the pages of 10,000 books takes a very long time. One hundred people who count 100 books each and then add the results are much faster.


> [!TIP] Vietnam perspective: the money transfer warning system
> The State Bank's SIMO system lets banks share information about suspicious accounts. By 20 December 2026 it had sent customers more than 8.9 million warnings. About 3.6 million times, customers stopped or cancelled the transfer, worth more than 11,900 billion dong in total. This is big data with both velocity and value.
> Source: [VietnamPlus, 23/12/2026](https://www.vietnamplus.vn/hon-36-trieu-luot-khach-hang-dung-huy-giao-dich-sau-canh-bao-rui-ro-trong-hoat-dong-thanh-toan-post1156334.vnp); [Doanh nhan Phap luat, 28/10/2026, data from Metric](https://doanhnhan.baophapluat.vn/thuong-mai-dien-tu-viet-nam-dat-442-000-ty-dong-sau-9-thang-cuoc-dua-dang-chuyen-sang-hang-gia-tri-cao.html)

> [!WARNING] Big does not mean right
> A million reviews from online shoppers say nothing about people who never shop online. Big data reduce random error, but they do not repair **bias in how the data were collected**. A small sample chosen well is often more reliable than a mountain of biased data.

**So does a small shop need big data?** Usually not yet. A few thousand orders fit easily in Excel or a SQLite file. The way of thinking in this course works for both: the SQL you write for 24 orders is the same SQL that runs on millions.`,c5iz8hxzsf:t,"181tdocm018":`> Lesson question: **the average order in the shop is 285 thousand dong. Should you call that a "typical order"?**

After this lesson, you can describe a new dataset with five questions, and choose correctly between the mean and the median *(CLO1, CLO2)*.

## 1. What is EDA?

**Exploratory data analysis (EDA)** means looking, counting and drawing before you build a model. You are not proving anything yet; you get to know the data and look for strange things.

First, name the **variable type**, because it decides how you calculate and draw:

- **Categorical:** sales channel, city. You can only count and find shares.
- **Numerical:** amount, quantity. You can find a mean and a spread.
- **Time:** order date. The order matters.
- **Identifier:** customer code, phone number. It looks like a number, but adding it makes no sense.

## 2. The first five questions

1. **What is one row?** A customer, an order, or an item in an order? Get this wrong and every count is wrong.
2. **How many rows, from which date to which date?**
3. **Which columns have missing data? Are there duplicate rows?**
4. **Are the smallest and largest values reasonable?** An age of 147 or a negative amount is a sign to ask again.
5. **Is the distribution skewed or balanced?** Compare the mean with the median.

## 3. Mean, median and outliers

Here are the 24 order amounts in the practice dataset (thousand dong), read in R:

\`\`\`r
amount <- c(300,240,120,300,360,60,180,330,120,660,300,180,
            90,330,300,210,120,240,480,870,300,120,240,390)
summary(amount)
IQR(amount)
boxplot.stats(amount)[["out"]]
\`\`\`

\`\`\`text
   Min. 1st Qu.  Median    Mean 3rd Qu.    Max.
     60     165     270     285     330     870
[1] 165
[1] 660 870
\`\`\`

The mean is 285 and the median is 270, so a few large orders pull the mean up. The **box rule** calls a value an outlier when it is above $Q_3 + 1.5 \\times IQR$ or below $Q_1 - 1.5 \\times IQR$. Here the interquartile range is $IQR = 330 - 165 = 165$, so the upper limit is $330 + 1.5 \\times 165 = 577.5$. Two orders, 660 and 870, are above it.


> [!EXAMPLE] Example 3: What is a typical order?
> Without the two outliers, the mean of the other 22 orders is only 241.4 thousand dong, while the median changes less.
> **Conclusion:** to talk about a "normal" customer, use the median, 270. To estimate total revenue, use the mean, because the total is the mean times the number of orders.

> [!WARNING] Do not delete outliers to look tidy
> An outlier may be a typing error, or it may be your best customer. Check the source first. Delete it only if you can show that it is wrong, and always write down what you deleted and why.

> Source: [R for Data Science, 2nd edition, Wickham et al.](https://r4ds.hadley.nz/)

## Exercises and self-check

1. Name the type of analysis: (a) Which month sold the most? (b) Why do customers in Da Nang buy little? (c) How many boxes of coffee will we need next week?
2. Name the variable type: order code, quantity, sales channel, order date.
3. Five employees earn (million dong) 8, 9, 9, 10, 44. Find the mean and the median. Which one belongs in an honest job ad?


> **Answers:** **(1)** a is descriptive, b is diagnostic, c is predictive. **(2)** Identifier; numerical; categorical; time. **(3)** The mean is 16 and the median is 9. Write 9, because four of the five people earn less than 16.`,"1y1voicbvom":"What does descriptive analysis answer?","2b1fslwzxb5":"What happened?","5sp9svxk1n":"What does diagnostic analysis answer?","1k0xrl2mwcb":"Why did it happen?",z5n0y81tid:n,"23xv3vp477x":"What may happen?","91421xwv9t":"What does prescriptive analysis answer?",lcud0z6ldq:o,"9nksi5asfy":"The five Vs of big data","1hl12uteh51":"How does a data warehouse differ from a data lake?","2fanfoq6vz2":"A warehouse holds cleaned data in tables; a lake holds raw data of every form",ay7h3qtom3:a,"23aqtlv7ldn":"Looking at, counting and drawing the data before modelling","1iyn664c1s3":"When do you use the median instead of the mean?","1zz4q4algii":"When the data are skewed or have outliers","1km4ims18uo":"Which V is about how trustworthy data are?",tmoxrtjwjz:s,tggh1xm902:r,x8olpeh15m:i,"23fmdqkyxxv":"An order table with code, date and amount","1ogmn1f2ye6":"A product list with prices",coc6mmnqu8:h,"2xk8g5u8n3":"Free text does not come in rows and columns, so you must process it before analysis.","15afb2jhebu":'"Why did more shoppers leave their carts this week?" belongs to which type of analysis?',"1v352xu2imy":"Descriptive","1w4yer6n5ch":"Diagnostic","10bpa2c6z4j":"Predictive",irbrxy9g77:l,ox02j57a84:d,whoycwt74p:c,"28ff6gekbmt":"Drawing a colorful chart for a flyer","1quqtua05bh":"Recognizing faces in photos",hrgtlgqfpi:u,nc0uc79t2h:m,"1chfspi8mhq":"SQL is strong at getting and filtering data from a database, and the statement can run again every day.",lh7ksg753w:p,"168gmd39vw9":"Such a large sample certainly represents the whole population","1g5755aeb85":"Adding 1 million more app users removes the bias","5xrhid83py":"With big data you need not check how it was collected","1mygho6ccc5":"The result can still be biased if it is used to describe the whole population",gc3ky283td:g,l2hvtpupsj:f,rq1mycov6d:y,gr80i4m9om:w,tsytgb3rrr:b,osp6vv37k:v,"7n1l0dlav2":"The order of 900 pulls the mean up to 280, above four of the five orders. The median of 130 is closer to most orders.","18183lc5dn4":"November revenue is double October's, but 36% came from one order. What should you advise the owner first?","14dbcou55ra":"Find out about that order before deciding on stock","16dzj9f71g3":"Double the stock for December","1f3agjervva":"Delete that order from the sales records","12x5rxvx2ho":"Raise all prices because demand is up",y0yc0zutu1:k,m75vknsbta:T,"140jk0dm9cf":"IQR = 200 - 100 = 100. The upper limit is 200 + 1.5 × 100 = 350 and the lower limit is 100 - 150 = -50. Only 360 is outside.","2ad7ps3il7v":`> Lesson question: **a bank made more than 45,000 calls to offer a term deposit, and almost 9 in 10 people said no. What should you ask the data so the next campaign wastes less effort?**

After this lesson, you can use a six-step model to turn a business problem into a question you can measure *(CLO1, CLO3)*.

## 1. A six-step model

| Step | What you do | Result |
| :---: | :--- | :--- |
| 1 | **Decision:** who will decide what, and when? | One decision sentence |
| 2 | **Question:** rewrite it as a question you can measure | Metric, group, period |
| 3 | **Data:** which columns, from where, and are you allowed to use them? | List of sources |
| 4 | **Preparation:** clean and join | Analysis table |
| 5 | **Analysis:** start with the simplest method | Tables, charts, models |
| 6 | **Action:** recommend, and say how you will check | Recommendation with a metric to follow |

Beginners often jump straight to step 5. Many projects fail at steps 1 and 2: a very careful analysis of a question nobody needs.

## 2. What is a measurable question?

A good question has four parts: which **metric**, for **whom**, in which **period**, **compared with** what. Compare:

- Vague: "Are customers happy?"
- Measurable: "In quarter 3, was the share of customers who bought again within 60 days higher on the Web than on TikTok?"

> [!EXAMPLE] Example 1: The term deposit account
> The Bank Marketing dataset from the University of California, Irvine (UCI) records marketing calls by a Portuguese bank: 45,211 rows, 16 features such as age, job, balance and month of the call, and whether the client opened a term deposit.
> **Decision:** whom should we call first next month with only 10 staff?
> **Descriptive:** 5,289 clients said yes, or 11.7%.
> **Measurable question:** which groups of clients say yes much more often than 11.7%?
> **Action:** call those groups first, then compare the yes rate with the last campaign.
> Source: [UCI, Bank Marketing](https://archive.ics.uci.edu/dataset/222/bank+marketing); [Keles & Keles, 2015](https://arxiv.org/pdf/1511.03532)


> [!WARNING] A "cheating" column in the data
> This dataset has a column for call duration. Clients who say yes usually talk longer, so the column predicts very well. But before the call, nobody knows how long it will be. The documentation advises you to drop it if you want a model for real use. Lesson 5.1 gives this mistake a name.
> Source: [nlpred package documentation, CRAN](https://search.r-project.org/CRAN/refmans/nlpred/html/bank.html)`,"3fk6d8xpkm":`> Lesson question: **the shop owner writes: "Give me the three biggest orders since October". Which statement gives the answer in one second?**

After this lesson, you can write a query that filters, sorts and limits rows from one table *(CLO2)*.

## 1. Read SQL like a sentence

**SQL** (Structured Query Language) is the language for asking questions of a relational database. You say **what** you want and the machine finds a way to get it. The practice dataset has a combined view called \`sales\`: each row is one order, and \`amount\` is in thousand dong.

\`\`\`sql
SELECT order_id, customer_id, order_date, amount
FROM sales
WHERE order_date >= '2026-10-01'
ORDER BY amount DESC
LIMIT 3;
\`\`\`

\`\`\`text
order_id  customer_id  order_date  amount
20        C03          2026-11-11  870
19        C01          2026-11-04  480
24        C01          2026-11-28  390
\`\`\`

Read it in order: **get** four columns, **from** the view \`sales\`, **only rows** dated from 1/10/2026, **sorted by** amount from high to low, **stop at** three rows.

## 2. Writing conditions

| You want to say | You write |
| :--- | :--- |
| Equal to one value | \`channel = 'Web'\` |
| In a list | \`channel IN ('Web', 'Shopee')\` |
| In a range | \`amount BETWEEN 200 AND 400\` |
| Starts with some text | \`order_date LIKE '2026-11%'\` |
| Both conditions are true | \`channel = 'Web' AND amount > 300\` |
| Empty cell | \`city IS NULL\` |

> [!EXAMPLE] Example 2: TikTok orders of 120 thousand dong or more
> The condition is \`channel = 'TikTok' AND amount >= 120\`. Of the 6 TikTok orders, 5 match; only order 6, worth 60, is left out.

> [!TIP] The machine does not run it in the order you write
> The running order is FROM, WHERE, GROUP BY, HAVING, SELECT, ORDER BY, LIMIT. If you remember it, you will see why conditions on rows go in WHERE and conditions on totals go in HAVING (Lesson 3.2).

## 3. NULL is not zero

\`NULL\` means **unknown**. Comparing "unknown" with anything gives "unknown", so \`city = NULL\` returns no rows. You must write \`IS NULL\`. Counting differs too: \`COUNT(*)\` counts every row, while \`COUNT(city)\` skips empty cells.

\`\`\`sql
SELECT COUNT(*) AS total_rows, COUNT(city) AS rows_with_city
FROM raw_customers;
\`\`\`

\`\`\`text
total_rows  rows_with_city
12          11
\`\`\`

> Source: [SQLite Tutorial](https://www.sqlitetutorial.net/); [W3Schools SQL](https://www.w3schools.com/sql/)`,j6e40o92ov:A,bqfykdx4h2:C,yh6hkothau:x,gr7hakzkxu:E,"1zc05o008jw":"Metric, group, period, comparison","18eey2qrbc2":"Filters rows by a condition","83zlg1qda9":"Sorts from high to low","1sd6clpo9i":"Unknown; use IS NULL to find it","1wj6o4lqaq6":"Removes spaces at both ends","1umqsjwy7b0":"What goes in a cleaning log?","243jg7qf873":"The error, how many rows, the fix and who decided",t5xvzz6fhm:S,"1184hs50tp5":"A line chart","29r1qob9w2y":"The chart for the relation between two numbers","1axtue9g55z":"A scatter plot","7ty1w77ut0":"Where must the axis of a bar chart start?","14uhpcp2jks":"At 0",xlhryj1xhz:L,"1gkh0qtidq":"Draw a chart",g5w9rb2ny8:q,regxwu81nm:I,"1l2plg0iwfp":"Clean the data","4hd66hnoqa":"Once you know who decides what, you know which question and data you need.","1pr0jk6n0yl":"Which SQL keyword filters rows?",qbuge192n7:N,"1grgs793qg2":"A table has 12 rows and the city column has 1 empty cell. What does COUNT(city) return?","1n0v7bwij5x":"COUNT with a column name skips NULL cells, so 12 - 1 = 11.",q24camqkrk:O,"12tal25rsg2":"A pie chart",yzv2x83ong:W,"1yzbho1dwsn":"A line chart connects points in time order, so it shows the trend.","1w9ogqbyo5d":"Why should you clean data in a new table?",gwi4tigzrp:R,"1vkx1oqvm84":"So that empty cells disappear by themselves","1pgchz56kp6":"Because a new table runs on more machines","9ovulk14ae":"To keep the original and be able to redo the work",blwexgmmg5:P,"268q4btziqo":"The view sales has 24 orders. Which query returns Web orders above 300 thousand dong, largest first?","1o7t6h9cdkq":"Both conditions must be true, so use AND; DESC sorts from high to low. Without DESC, SQL sorts from low to high.","1sosg5wpoy5":"A bar chart has a vertical axis starting at 80: shop X has 100 and shop Y has 85. What will readers wrongly believe?",vgsbcd0lod:D,qw78gi3lgy:M,"1qdumsw4kj9":"Shop Y is higher than shop X","1fwxek7lmf3":"Nothing, because the numbers are correct",j8jct4g1z5:z,"15lw07wefnq":"Two rows for the same customer code show two different cities. What is the most responsible action?","2vls5gsdf4":"Pick the first row to save time",jeazkk6xdk:j,"29vtnvbgrzd":"Delete both rows","11z4u3dr6aj":"Keep both and tell nobody","1m03pcqzpgb":"Conflicting rows are not simple duplicates. You need evidence to choose, and a record so others can check.","1w0y68d7hht":`> Lesson question: **the owner asks: "Is this month better than last month?" Is one revenue figure enough to answer?**

After this lesson, you can choose suitable metrics, calculate growth and break revenue into parts to find causes *(CLO1, CLO3)*.

## 1. Five common descriptive techniques

| Technique | Question it answers | Example from the shop |
| :--- | :--- | :--- |
| Counts and totals | How many, how much? | 24 orders, 6,840 thousand dong |
| Centre and spread | What is typical, and how much does it vary? | Median 270, lowest 60, highest 870 |
| Share | Which part is the largest? | The Web has 45.2% of revenue |
| Growth | How much did it change? | September is up 17.1% on August |
| Cross table | How are two categories related? | Channel by city |

$$\\text{Growth} = \\frac{\\text{new} - \\text{old}}{\\text{old}} \\times 100\\%$$

In this formula, *new* is this period's value and *old* is the last period's value. Descriptive analysis has three big benefits: the team shares one set of facts, problems show up early, and you get a baseline for judging every later prediction.


## 2. KPIs: few but right

A **KPI (key performance indicator)** is a metric tied to a goal, with a person responsible for it. Online shops often follow revenue, orders, average order value (AOV), conversion rate, repeat purchase rate and the cost of getting a new customer (CAC).

> [!WARNING] When a metric becomes a target
> Pay staff by the number of calls and they will make many short calls. Give each KPI a "balancing" metric. For example, if you measure orders, also measure the return rate.

## 3. The metric tree: from "how much" to "why"

Write a big metric as a product or a sum of smaller ones, and you will see which branch holds the cause:

$$\\text{Revenue} = \\text{Orders} \\times \\text{AOV}$$

> [!EXAMPLE] Example 1: Why did November revenue double?
> **October:** 5 orders, 240 thousand dong on average, revenue 1,200.
> **November:** 6 orders, 400 thousand dong on average, revenue 2,400.
> **Splitting the cause:** orders rose 20% and the order value rose 66.7%. Multiply: 1.2 × 1.667 = 2. Most of the growth came from bigger orders.

> [!TIP] Vietnam perspective: nominal growth and real growth
> In the 11 months of 2026, Vietnam's retail sales of goods and services reached 7,343.0 thousand billion dong, up 13.9%. Without price changes, growth was 8.4%. When you report revenue, say whether you have removed the effect of prices.
> Source: [National Statistics Office, 12/2026](https://www.nso.gov.vn/bai-top/2026/12/bao-cao-tinh-hinh-kinh-te-xa-hoi-thang-muoi-mot-va-11-thang-nam-2026/)`,"1f9jl8eh5hq":`> Lesson question: **the city is in the customer table and the amount is in the order data. How do you find out which city buys the most?**

After this lesson, you can summarize by group and join tables in SQL without counting twice *(CLO2)*.

## 1. GROUP BY: collect rows into groups

\`\`\`sql
SELECT channel,
       COUNT(*) AS orders,
       SUM(amount) AS revenue,
       ROUND(AVG(amount), 1) AS avg_order
FROM sales
GROUP BY channel
ORDER BY revenue DESC;
\`\`\`

\`\`\`text
channel  orders  revenue  avg_order
Web      8       3090     386.3
Shopee   10      3030     303.0
TikTok   6       720      120.0
\`\`\`

Each channel now has one row. The Web and Shopee have almost the same revenue, but the Web needs only 8 orders because each is bigger. TikTok's average order is only 120 thousand dong. **Rule:** a column in SELECT that is not inside a function (SUM, COUNT, AVG...) must be in GROUP BY.

To filter **after** the summary, use HAVING. For example, find customers with 3 orders or more:

\`\`\`sql
SELECT customer_id, COUNT(*) AS orders, SUM(amount) AS revenue
FROM sales
GROUP BY customer_id
HAVING COUNT(*) >= 3
ORDER BY revenue DESC;
\`\`\`

\`\`\`text
customer_id  orders  revenue
C01          6       2490
C03          4       1770
C06          3       690
C09          3       570
C02          3       420
\`\`\`

## 2. JOIN: connect two tables by a shared key

A **key** is the column that identifies the same thing in two tables, here \`customer_id\`.

\`\`\`sql
SELECT c.city,
       COUNT(DISTINCT c.customer_id) AS customers,
       COALESCE(SUM(s.amount), 0) AS revenue
FROM customers c
LEFT JOIN sales s ON s.customer_id = c.customer_id
GROUP BY c.city
ORDER BY revenue DESC;
\`\`\`

\`\`\`text
city  customers  revenue
HCM   5          3210
HN    3          3030
DN    2          600
\`\`\`

- **JOIN** (or INNER JOIN) keeps only customers who have orders.
- **LEFT JOIN** keeps every customer in the left table; those with no order get NULL. That is why Ho Chi Minh City shows all 5 customers, including C10 who has never bought.

> [!EXAMPLE] Example 2: Customers who signed up but never bought
> Use LEFT JOIN and keep the rows with no match: \`WHERE s.order_id IS NULL\`. The result is C10. These people should get a welcome message with a first-order offer.

## 3. The most expensive mistake: double counting

One order has several items. If you join orders with items and then count, each order is counted several times:

\`\`\`sql
SELECT COUNT(*) AS wrong_count,
       COUNT(DISTINCT o.order_id) AS right_count
FROM orders o
JOIN order_items i ON i.order_id = o.order_id;
\`\`\`

\`\`\`text
wrong_count  right_count
41           24
\`\`\`

The right answer is 24 orders. The 41 is the number of item lines. **A good habit:** count the rows before and after each join. If the number jumps, the key on the right side is repeated.

> [!EXAMPLE] Example 3: How was the view sales built?
> The practice script joins three tables: orders, items and products. The amount of an order is the sum of quantity times price, grouped by order code. Order 1 has 2 boxes of coffee at 120 and 1 pack of cookies at 60, so it is 2 × 120 + 60 = 300 thousand dong.`,xno0d2qda3:B,rnrl0x7wwf:_,fp1odbvdr8:H,"1jnwvjpyip4":"The cost of getting one new customer",ci757ypgfu:F,"15zsefos40n":"How does HAVING differ from WHERE?","1fc13yj0rwp":"WHERE filters rows before grouping; HAVING filters groups after","19k1dp24gu9":"Keeps every row of the left table; no match gives NULL","1h15foqx10g":"What are R, F and M?","24szbg3hzzh":"Last purchase, number of purchases, total spent","1fjgmz6iarw":"How does real growth differ from nominal growth?","2cpoebrfoxl":"Real growth has the effect of rising prices removed","1jgz7hcov4b":"In RFM, what does R measure?",xwwqbesc5y:U,qtn64aerlz:$,"1iwz6a3dypy":"Days since the last purchase","17usq5am8e6":"Return rate","15nrtvly10j":"R is Recency, the last purchase. F is the number of purchases and M is the money.","16hhhwbj2qw":"To keep customers with no orders, which join should you use from the customer table?","1p3gvx5jovz":"LEFT JOIN keeps every row of the left table even without a match.","1gc2fu7300q":"You want channels with total revenue above 1,000. Where does the condition go?","23iehht53th":"WHERE, because WHERE runs faster","1uj7mf3s5i8":"HAVING, because the total exists only after grouping",ummw88jkps:Y,bft34bz0bg:G,"2fbah3xewrc":"WHERE runs before grouping, so it does not know the total of each channel yet.","1v9a7a4046x":"Revenue rose 13.9%, or 8.4% without price changes. What does 8.4% tell you?",fv4voqmpkx:Q,c0rbh5a0md:V,xkcdxgttao:X,"121nm3kv1lk":"How much the volume of goods and services sold really grew","2fucusc91pj":"Removing prices shows the growth in volume, called real growth.","1mtx85c90zq":"A company pays bonuses only for the number of orders closed. What is the biggest risk?","7zwpkl6uff":"Orders cannot be counted","1jqe4t1u6pv":"Customers are always happier","14g3iry2y02":"Revenue surely falls to 0","1ccuuyvew5q":"Staff push customers to buy, and many orders are returned",bdnzn3kgel:J,upnlakwr28:K,"2byzhbp4cbo":"Up 10%",mk8ks6vdt0:Z,if2zo8mdvh:ee,"1r7ulxq2o8":"Down 10%","1243guxleoq":"1.10 × 0.90 = 0.99. Orders rose 10% but the order value fell 10%, so revenue fell 1%.","26gyfkejt1v":"The orders table has 24 orders. After joining the items table, COUNT gives 41 rows. How do you count orders correctly?","2b6ru6ivy24":"Each order has several items and so appears on several rows. DISTINCT counts each order code once.","2ea3m3hz8ye":"Customer A bought 2 days ago, 12 orders. Customer B bought 95 days ago, 6 orders, and used to buy every month. You can afford one offer of 50 thousand dong. What makes the most sense?","17x4b9ubvxc":"Send it to A, who has the most orders","2df1q2jynmx":"Send it to B, who used to buy regularly and is now leaving",h5f6eklzfz:te,"2cnhqdg0k2h":"Give each 25 thousand dong, because that is fair","10ijvyt3618":"A will probably buy again without an offer. An offer helps most where it can change behavior, as with B.",mc0hm2h6w:ne,"1183cvfshej":"Taking part (CLO4)","1rezhj6pnre":"Clear work table, everyone contributes, on time, honest about AI help.",pj35a3qjyl:oe,k4ey64r17l:ae,"1xkv21514w3":"Quality of ideas and conclusions (CLO3)","1ev84zcaggx":"Three measurable questions, a readable dashboard and a conclusion that leads to one concrete action.","1ve1v3hv7b6":`> Lesson question: **in the past eight weeks, weeks with more advertising had more revenue. If you spend 10 million dong next week, what should you expect?**

After this lesson, you can run and read a linear regression, and say clearly what the model does not prove *(CLO1, CLO2, CLO3)*.

## 1. The idea

**Linear regression** finds the straight line that passes closest to the points:

$$\\hat{y} = b_0 + b_1 x$$

- $x$ is the **explanatory variable** (advertising) and $\\hat{y}$ is the **predicted value** (revenue).
- $b_1$ is the **slope**: how much $\\hat{y}$ changes when $x$ rises by 1 unit.
- A **residual** is the real value minus the predicted value. The best line makes the sum of squared residuals as small as possible.

## 2. Run it in R

The eight weeks of data below are made up for practice, in million dong:

\`\`\`r
ads     <- c(2, 3, 4, 5, 6, 7, 8, 9)
revenue <- c(31, 38, 41, 50, 52, 61, 64, 71)
model   <- lm(revenue ~ ads)
round(coef(model), 2)
round(summary(model)[["r.squared"]], 3)
predict(model, data.frame(ads = 10), interval = "prediction")
\`\`\`

\`\`\`text
(Intercept)         ads
      20.10        5.62
[1] 0.99
       fit      lwr      upr
1 76.28571 71.56343 81.00799
\`\`\`

> [!EXAMPLE] Example 1: Reading the result in words
> **Slope 5.62:** between 2 and 9 million dong, a week with 1 million more in advertising had about 5.62 million more revenue on average.
> **R² = 0.99:** the line explains about 99% of the variation in revenue over these eight weeks. Real data are rarely this tidy.
> **Prediction:** with 10 million, expect about 76.3 million, with a 95% prediction interval from 71.6 to 81.0 million. Report the interval, not just one number.


## 3. Three things regression does not tell you

1. **It does not prove a cause.** Maybe in holiday weeks the shop both spends more and gets more visitors. To know whether advertising causes revenue, run an experiment (Lesson 5.3).
2. **It does not hold outside the data.** The model says 30 million brings 188.7 million, but no week spent more than 9 million. Advertising often "saturates": more money no longer brings as many new customers.
3. **It does not warn you.** Plot the residuals. If they curve or fan out, a straight line is not suitable.

> [!TIP] Multiple regression
> Add variables with a plus sign, for example \`lm(revenue ~ ads + holiday)\`. The advertising coefficient then means "with the other variables held constant". This helps separate the effect of holidays, but it still does not replace an experiment.

> Source: [An Introduction to Statistical Learning, R edition (free to read)](https://www.statlearning.com/)`,"27g65xfhqss":`> Lesson question: **a model correctly says for 88% of clients whether they will open a term deposit. An employee with no model says "no" for everyone and is also right 88% of the time. Who is better?**

After this lesson, you can build and read a confusion matrix, and choose the right measure for the cost of each mistake *(CLO1, CLO2, CLO3)*.

## 1. What is classification?

Regression predicts **a number**. **Classification** predicts **a label**: yes or no, leave or stay, fraud or normal. Two methods to learn first:

- **Logistic regression** gives a **probability** from 0 to 1. You choose a threshold, for example above 0.5 means "yes".
- A **decision tree** gives a chain of yes/no questions, such as "more than 60 days without buying?", so it is easy to explain to a manager.

## 2. The confusion matrix

Suppose a model predicts which customers will leave, tested on 200 customers whose outcome is known (made-up numbers):

| | Predicted: leave | Predicted: stay | Total |
| :--- | :---: | :---: | :---: |
| **Actual: leave** | 30 (TP) | 10 (FN) | 40 |
| **Actual: stay** | 20 (FP) | 140 (TN) | 160 |
| **Total** | 50 | 150 | 200 |

- **Accuracy** = correct predictions out of all = (30 + 140) / 200 = 85%.
- **Precision** = of those flagged, how many are right = 30 / 50 = 60%.
- **Recall** = of those who really leave, how many are found = 30 / 40 = 75%.
- **F1** balances the two: $2 \\times \\frac{0.6 \\times 0.75}{0.6 + 0.75} = 0.67$.


> [!EXAMPLE] Example 2: The 88% trap
> In the Bank Marketing dataset, 88.3% of clients said no. A 2015 study tried several methods on it, and a neural network had the best accuracy, 88.31%.
> A person who always says "no" is also right about 88.3% of the time, but finds **0** interested clients, so recall is 0. When one label is much more common, do not look at accuracy alone. Ask for precision and recall, and always compare with the "always guess the majority" baseline.
> Source: [Keles & Keles, 2015](https://arxiv.org/pdf/1511.03532)

## 3. Which mistake costs more?

| Situation | Miss (FN) | False alarm (FP) | Priority |
| :--- | :--- | :--- | :--- |
| Fraud warnings on transfers | A customer loses money | A customer spends seconds reading a warning | Recall |
| Automatic account blocking | A bad account works a little longer | A good customer cannot withdraw money | Precision |
| Gifts to keep customers | You lose a customer | You waste a gift | Depends on customer value and gift cost |

If you lower the probability threshold, recall rises but precision usually falls. No threshold is right for every case. Lesson 5.3 chooses it with money.

> [!WARNING] Predicted labels attach to people
> "Customer at risk of fraud" is a guess, not a fact about that person. For decisions with a big effect, such as blocking an account or refusing a loan, a human must review the case and the customer must have a way to complain.`,"42sn436zlf":`> Lesson question: **in Lesson 3.3 you set the limits for the segments yourself. If the computer does the grouping, will it give the same result?**

After this lesson, you can run k-means in R, explain why scaling is needed, and give each cluster a useful name *(CLO1, CLO2, CLO3)*.

## 1. Supervised and unsupervised learning

Regression and classification are **supervised learning**: past data come with the answers. **Clustering** is **unsupervised learning**: there are no answers, and the computer only puts similar things together. The **k-means** algorithm has four steps:

1. Choose the number of clusters $k$ and place $k$ centres at random.
2. Assign each point to the nearest centre.
3. Move each centre to the mean of its points.
4. Repeat steps 2 and 3 until no point changes cluster.

## 2. Why scale the data?

Variables with large units dominate the distance. Customers who differ by 300 thousand dong look farther apart than customers who differ by 5 orders, just because 300 is larger than 5. **Scaling** gives each variable a mean of 0 and a standard deviation of 1, so they count equally:

$$z = \\frac{x - \\bar{x}}{s}$$

## 3. Run it on the shop's 9 customers

\`\`\`r
rfm <- data.frame(
  orders = c(6, 3, 4, 1, 2, 3, 1, 1, 3),
  spend  = c(2490, 420, 1770, 300, 180, 690, 120, 300, 570),
  row.names = paste0("C0", 1:9))
set.seed(1)
km <- kmeans(scale(rfm), centers = 3, nstart = 20)
groups <- split(rownames(rfm), km[["cluster"]])
unname(groups[order(-tapply(rfm[["spend"]], km[["cluster"]], mean))])
aggregate(rfm, list(cluster = km[["cluster"]]), mean)
\`\`\`

\`\`\`text
[[1]]
[1] "C01" "C03"

[[2]]
[1] "C02" "C06" "C09"

[[3]]
[1] "C04" "C05" "C07" "C08"

  cluster orders spend
1       1   5.00  2130
2       2   1.25   225
3       3   3.00   560
\`\`\`

> [!EXAMPLE] Example 3: Reading and naming the three clusters
> **C01, C03:** 5 orders and 2,130 thousand dong on average: "big buyers".
> **C02, C06, C09:** 3 orders and 560 thousand dong on average: "regulars".
> **C04, C05, C07, C08:** 1.25 orders and 225 thousand dong on average: "light buyers".
> The result is close to the table made by hand in Lesson 3.3. **Without** scaling, the computer puts C01 and C03 in two separate clusters and all the other 7 customers in one, because only money has a say.


## 4. How do you choose k?

**The elbow method:** plot the total distance inside clusters against $k$ and choose the point where the line starts to flatten. Here the total falls from 16 ($k = 1$) to 3.68 ($k = 2$), 1.48 ($k = 3$) and 0.36 ($k = 4$). The numbers only suggest. The deciding question is: **can you do something different for each group?** If your team can run only 3 programs, 8 clusters are useless.

> [!TIP] Clustering always returns clusters
> Even if the data have no groups, k-means still returns $k$ groups. Check by running it again with another \`set.seed\` or without a few customers. If the groups change a lot, do not build a strategy on them.`,dwlew56nxg:se,"1u2f8uptixf":"What does regression predict, and classification?","16r54qh96y4":"Regression predicts a number, classification a label","1fv0shsxt1z":"What is a residual?","90voeieby9":"Real value minus predicted value","147x24gsl7w":"Of those flagged, the share that is right: TP / (TP + FP)","1f7c2i2rzre":"Of the real positives, the share found: TP / (TP + FN)","2dmirr6hlo":"What is unsupervised learning?",edgtwemhmp:re,"1oqpd577ksw":"Why scale before k-means?","1ptjbuzly9m":"So that variables with large units do not dominate the distance","25esblyl52e":"What is the naive forecast?","2ftb5w9j7su":"The next period equals this one; used as a baseline","22u0diiynht":"Mean absolute percentage error","13z0b9e9w4k":"To predict whether a customer will leave or stay, which technique do you use?",t8u57td8bm:ie,"1q4t9nsr8a6":"Clustering","1i0z986k5np":"Classification",j2rbhh7ory:he,ke4d9nprqg:le,"10v061st1si":"What is the naive forecast for next month?","2dyqf2ntcg3":"The same as this month's value","1nwyh1x6vja":"The mean of the whole year",zv59f28jem:de,"1ok9i50ki4y":"The highest value ever","153akxhakxm":"Naive is the simplest baseline. Another method is worth using only if its error is smaller.","39qsx8suho":"A regression gives $\\hat{y} = 20 + 5.6x$, where $x$ is advertising and $y$ is revenue (million dong). What does 5.6 mean?","18zt8hlcxzg":"With no advertising, revenue is 5.6 million","48gaf29w6":"1 million more in advertising goes with 5.6 million more revenue on average","1g3koxlgxck":"The model is right 5.6% of the time","1tp5tfsgn6o":"Advertising is surely the only cause of revenue","11doy19mjqx":"The slope is the average change in y when x rises by 1 unit; it does not prove a cause.","3628ylz3ju":"You run k-means on age (18 to 70) and income (5,000,000 to 80,000,000 dong) without scaling. What happens?","5doxsrmqdo":"The clusters depend almost only on age","1udv4spm0nb":"The algorithm gives an error and stops","15ha26fmttb":"The result is the same as with scaling","1qouq9dy0bc":"The clusters depend almost only on income","4qkizsgbuy":"Income has far larger units, so it dominates the distance between customers.","1s4n20mwtnt":"A model flags 50 customers and is right about 30. In fact 40 customers left. What are precision and recall?","11v4zoonimw":"75% and 60%","1jseisdrxv9":"85% and 80%","2di3yq6ndh7":"30% and 40%",byd72oe7r1:ce,"17boee6ginu":"Precision = 30/50 = 60%. Recall = 30/40 = 75%.",jn211wakaq:ue,"13azlw583lw":"The model is very good, because it is right 98% of the time","1xni5til4yy":"It is enough to raise accuracy to 99%","1xt04ako9hy":"The model is useless for this goal, because recall is 0",sfdtm77gsf:me,f2m3rh1kmm:pe,"7kkvzz61hr":"The last four months sold 60, 90, 100, 110. What is the MA3 forecast for next month?","13zv0h4kuru":"Use only the last three months: (90 + 100 + 110) / 3 = 100.",x5db16gzi2:ge,"1xpvqpclnib":"Refuse at once and give no reason","28vub6xxbry":"Treat it as a guess and have a person review the file before deciding","2dl4j2af03n":"Tell the client's acquaintances","11mugjrl742":"Delete the result because models can be wrong","1vq078aov9f":"A predicted label is not a fact about a person. Decisions with a big effect need human review and an explanation.",ifcmtijfon:fe,"25oueup3h52":`> Lesson question: **your group has three weeks for the essay. If you spend two and a half weeks on charts and models, what is most likely to go wrong?**

After this lesson, you can describe the data processing cycle and the six CRISP-DM phases, then plan your group's project *(CLO1, CLO3)*.

## 1. The data processing cycle

Whatever the tool, data go through six steps and then start again with a new question:

1. **Collect:** from sales software, surveys, websites, sensors.
2. **Prepare:** clean and make formats consistent.
3. **Input:** load into a database or a standard file.
4. **Process:** join, summarize, calculate, run models.
5. **Output:** tables, charts, reports, alerts.
6. **Store:** keep with access rights, and **delete when the purpose has ended**.

In companies, steps 1 to 3 are often automated and called **ETL**: extract, transform, load into the data warehouse.

## 2. CRISP-DM: adding the business side

**CRISP-DM** is a popular process for data mining projects. It starts and ends in the business, not in the computer.

| Phase | Question to answer | Example: keeping customers |
| :--- | :--- | :--- |
| 1. Business understanding | Which decision will change? | Who gets a stay offer |
| 2. Data understanding | What do we have, what is missing? | 12 months of orders, no reasons for leaving |
| 3. Data preparation | What is one row? Which columns can we use? | One row per customer with R, F, M |
| 4. Modelling | Which simple method comes first? | The 60-day rule, then a decision tree |
| 5. Evaluation | Does it beat the baseline? Does it pay? | Compare with the 60-day rule on the test set |
| 6. Deployment | Who uses it, who watches it? | A list every Monday, measured again each month |

CRISP-DM goes in both directions. After you understand the data, you often have to go back and change the question. That is normal, not a failure.

> [!EXAMPLE] Example 2: A three-week plan for the group essay
> **Week 1:** fix the question, get the data, go through the five EDA questions. By the weekend you need a raw table that opens.
> **Week 2:** clean, keep the log, do the descriptive analysis and one simple model with a baseline.
> **Week 3:** evaluate, write the recommendation, ask another group to read it. Keep the last two days for corrections.

> [!TIP] Thin but complete
> In the first week, make a very rough version that goes from start to finish: one question, one table, one chart, one recommendation. Then improve each part. Groups that perfect step 1 before step 2 often never reach step 6.`,"2chiqp9k9hp":`> Lesson question: **a model says a customer has a 25% chance of leaving. Should you give a 50 thousand dong voucher to keep them?**

After this lesson, you can calculate expected profit to choose when to act, and read an A/B test correctly *(CLO2, CLO3)*.

## 1. When should you act?

Suppose (made-up numbers) a voucher costs 50 thousand dong, a customer who stays brings 500 thousand more profit, and the voucher convinces only 30% of those about to leave. For a customer with probability $p$ of leaving, the expected profit is:

$$E = p \\times 0.3 \\times 500 - 50$$

Act when $E > 0$, that is $p > 50 / 150 \\approx 33.3\\%$. A customer with a 25% chance of leaving gives $E = 37.5 - 50 = -12.5$, so **do not send it**. The right threshold comes from costs and benefits, not from the software's default of 50%.


> [!EXAMPLE] Example 3: What is the model in Lesson 4.2 worth?
> **Give to the 50 flagged customers:** costs 2,500; of the 30 really about to leave, 9 stay and bring 4,500. Net gain: 2,000 thousand dong.
> **Give to all 200 customers:** costs 10,000; 12 stay and bring 6,000. Net loss: 4,000 thousand dong.
> The model is right in only 60% of its alarms and still makes money. Its value lies in the decision, not in the score.

## 2. A/B tests: ask reality instead of guessing

Where does the 30% above come from? You must test. An **A/B test** splits customers **at random** into two groups: A stays the same and B gets the change. Because the split is random, the groups are alike in everything else, so a difference comes from the change or from chance. A statistical test tells you whether chance alone is enough to explain it.

The old page has 40 orders from 1,000 visits; the new page has 56 orders from 1,000 visits:

\`\`\`r
small <- prop.test(c(56, 40), c(1000, 1000), correct = FALSE)
large <- prop.test(c(280, 200), c(5000, 5000), correct = FALSE)
round(c(p_small = small[["p.value"]], p_large = large[["p.value"]]), 4)
round(100 * small[["conf.int"]][1:2], 1)
round(100 * large[["conf.int"]][1:2], 1)
ceiling(power.prop.test(p1 = 0.04, p2 = 0.056, power = 0.8)[["n"]])
\`\`\`

\`\`\`text
p_small p_large
 0.0942  0.0002
[1] -0.3  3.5
[1] 0.8 2.4
[1] 2801
\`\`\`

> [!EXAMPLE] Example 4: Same rates, two conclusions
> **1,000 visits per group:** rates of 4.0% and 5.6%, p-value 0.094. The real difference may be anywhere from -0.3 to 3.5 percentage points. Not enough evidence yet.
> **5,000 visits per group:** still 4.0% and 5.6%, but p is 0.0002 and the difference is from 0.8 to 2.4 percentage points. You can switch to the new page.
> To have an 80% chance of detecting this difference, you need about 2,801 visits per group. Calculate the sample size **before** you start.

## 3. Four common testing mistakes

- **Stopping as soon as it looks good.** If you check every day and stop when p is below 0.05, you make more false conclusions. Fix the end date in advance.
- **A split that is not random:** old customers see A, new customers see B.
- **Testing ten things at once** and showing only the good result.
- **Forgetting the balancing metric:** orders rise but so do returns.

## Exercises and self-check

1. A model has a training error of 1.2 and a test error of 9.5. What is wrong? Give two fixes.
2. A reminder message costs 2 thousand dong, a customer who stays brings 100 thousand, and it convinces 10% of those about to leave. From what probability of leaving should you send it?
3. You predict December revenue with a column "staff year-end bonus", which is fixed in January. What is the problem?


> **Answers:** **(1)** Overfitting. Use a simpler model, get more data or use fewer variables. **(2)** p × 0.1 × 100 > 2, so p > 20%. **(3)** Data leakage: in December nobody knows that number yet, and it also depends on December revenue itself.`,"1lej2wtqeu9":"What is the test set for?",rtyyf3rdqu:ye,"1yozvhbmume":"The sign of overfitting",wl0tuz03gl:we,"1x7lqzhgk9j":"What is data leakage?",hyw36bqrk2:be,sd9jum1co9:ve,klaab7zn7x:ke,"228h69txfig":"Extract, transform, load into the warehouse","4al1343201":"What should the threshold for action depend on?",nqk8031a48:Te,"2ayt1ghvtkd":"Why must an A/B test split at random?","21g3upgsuwc":"So that the groups are alike in everything else","1ufzwccb201":"What is the first phase of CRISP-DM?","13o1de8bvs6":"Modelling",z8tjwzdy7h:Ae,"2bbehgbs0ir":"Business understanding","64adp8t89o":"Deployment","8pb50ivul":"You must know which decision will change before you choose data and models.","29m35yi8z5z":"When is the test set used?","1gl0drk4osw":"Only to score the finished model",q34lhynnka:Ce,"1gi9rprtw6t":"When the training set is lost","2ggxdob8h6z":"Only when the data have errors",oktstm85ic:xe,"1v8o6kirtxl":"Model A has a training error of 0.5 and a test error of 12. Model B has 3.0 and 3.4. Which should you choose?","8wdmdxo0ss":"A, because it has the smallest training error","1zocbwhnqh4":"B, because its error on new data is much smaller",jrcenuo84m:Ee,"26w77aex26f":"Neither, because accuracy is missing","1mydely5pis":"A is overfitted: very good on old data and poor on new data. We use models on new data.",v18f9p8pgj:Se,nb2e0mvzss:Le,"1364clwo1r0":"The number of items in the cart","17tmjv5z5iq":"The sales channel","1tuntvea0gb":"The amount refunded to the customer","1ryjmjtd529":"Money is refunded only after a cancellation, so nobody knows this value when the order is placed.","1pr2bayybud":"A gift voucher costs 40 thousand dong and convinces 20% of customers about to leave. Each one who stays brings 400 thousand in profit. Above what probability of leaving should you send it?",m3b337k2cy:qe,glglw87b8q:Ie,fgxd6x61na:Ne,k2g2amxj09:Oe,"27pni41ws57":"Not enough evidence yet, because the interval contains 0","5b3e4gftqs":"The two versions are exactly the same","20rb2k9328l":"An interval containing 0 means the data still fit with no difference. You need more participants.","1ds4492ga0c":"Your group has 3 weeks for a data project. What best reduces the risk of missing the deadline?","2cr9xsvuis9":"In week one, make a rough version with every step, then improve it",l5whsog5k4:We,"25c20f2txef":"Perfect each step before moving on","1ppie46388p":"Each person takes a different topic and you join them later","1hk3a6u04tw":"A rough full version shows missing data early, while there is still time to fix it.","2xdcpxsujh":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI for comments on slide wording and for possible questions from the audience. The analysis, charts and speech must be your own. State clearly: which tools you used, for what, and what you checked and changed.

## Requirements

Same group as Assignment 1, weeks 5 to 6. Topic **One prediction, one decision**: present to the "board" (your class) a simple model and the decision it supports *(CLO1, CLO2, CLO3)*:

1. **Choose one of the four techniques** in Chapter 4: regression, classification, clustering or forecasting.
2. **Split the data** into training and test parts. For clustering, run it again with another seed to see whether the groups are stable.
3. **Compare with a very simple baseline**: the majority guess, the naive forecast or a rule made by hand.
4. **Turn the result into money or action:** who does what, when, and what happens if the model is wrong.
5. **Be honest about the limits:** where are the data biased, and which column might leak?

**The presentation:** 10 minutes of talk and 5 minutes of questions, at most 8 slides. Every member speaks. Each slide has one main point written as a sentence, and every chart has a unit and a source.

**Hand in:** the slides, the R or SQL file, and one page answering the three hardest questions you expect.

> [!TIP] Start with the conclusion
> The first slide should say: "We recommend ... because ...". When listeners know what they must decide, they follow the analysis better.`,"23hmv2s7yus":"Slide design","2fjc3qt1fsf":"At most 8 slides, one main point each, readable text, charts with units and sources.","1uhq1qgkj4l":"Content (CLO1, CLO3)","1nntd7nqjtq":"The right technique, a baseline and a test set, a result turned into action, and clear limits.",czuaqk6ouw:Re,bnpkssefz5:Pe,"1wmllq4w8kg":"Speaking and answering","1k2an7fisnd":"Every member speaks, the words suit people who do not work with data, answers fit the questions.","1lnrvn2vdbi":"Time",vyw9z7e3gt:De,"90mriz5j3x":`> Lesson question: **you dig in the data and find that customers born in March spend 20% more. Should you launch a "Golden March" campaign?**

After this lesson, you can explain data mining, match methods to problems and go through the four stages *(CLO1, CLO3)*.

## 1. What is data mining?

**Data mining** means finding patterns that are **useful, previously unknown and testable** in a large amount of data. It differs from an ordinary query: when you write SQL for "November revenue", you know what you are looking for. When you mine, you ask "is there anything interesting here?".

| Group of methods | What it finds | Example | Lesson |
| :--- | :--- | :--- | :---: |
| Classification | The label of a new case | Spam or not | 4.2 |
| Regression, forecasting | A number | Next week's demand | 4.1, 4.4 |
| Clustering | Similar groups | Customer segments | 4.3 |
| Association rules | Things that go together | Items bought together | 6.2 |
| Anomaly detection | Points far from the rest | Suspicious transactions | 1.4 |
| Text mining | Topics, feelings | Customer reviews | 6.3 |

## 2. Four stages

Books divide the steps a little differently. This course uses four stages, which match the six CRISP-DM phases in Lesson 5.2:

1. **Define the problem and collect data:** question, sources, right to use them.
2. **Prepare the data:** clean, join, choose columns, create new ones. This stage usually takes the longest.
3. **Mine:** run a few methods, starting with a simple one.
4. **Evaluate and apply:** does the pattern hold on new data, is it useful and is it legal?

> [!EXAMPLE] Example 1: Testing the "March" finding
> You compared 12 birth months. If birth month really has no effect and each comparison has a 5% chance of a false alarm, the chance of at least one false "finding" is about 46%.
> **The right way:** treat "March" as a hypothesis and check it on another year or on customers you have not used. If it disappears, it was a coincidence.


> [!TIP] Three questions before you trust a pattern
> Does it repeat on new data? Is there a sensible explanation? What will we do differently now that we know? If one answer is missing, do not spend money yet.`,"1pbbwem7zgm":`> Lesson question: **coffee and cookies were bought together 7 times, lotus tea and honey only 5 times. Which pair should become a bundle?**

After this lesson, you can calculate support, confidence and lift, and use them to recommend a bundle *(CLO2, CLO3)*.

## 1. Count pairs in SQL

Join the item table **with itself** by order code. The condition "first code smaller than second code" makes sure each pair is counted once:

\`\`\`sql
SELECT p1.name AS item_a, p2.name AS item_b, COUNT(*) AS orders_together
FROM order_items a
JOIN order_items b ON a.order_id = b.order_id AND a.product_id < b.product_id
JOIN products p1 ON p1.product_id = a.product_id
JOIN products p2 ON p2.product_id = b.product_id
GROUP BY item_a, item_b
HAVING COUNT(*) >= 2
ORDER BY orders_together DESC;
\`\`\`

\`\`\`text
item_a     item_b   orders_together
Coffee     Cookies  7
Lotus tea  Honey    5
\`\`\`

## 2. Three measures of a rule

The rule "A leads to B" means: orders with A often have B. Of the 24 orders, 12 have coffee, 11 cookies, 8 lotus tea and 7 honey.

$$\\text{support} = \\frac{n(A, B)}{n} \\qquad \\text{confidence} = \\frac{n(A, B)}{n(A)} \\qquad \\text{lift} = \\frac{\\text{confidence}}{n(B) / n}$$

- **Support:** in what share of orders does the pair appear? If it is too low, it is not worth the effort.
- **Confidence:** of the orders with A, what share has B?
- **Lift:** how many times more likely is B when A is there, compared with normal? 1 means no link, above 1 means they go together, below 1 means they often replace each other.

For the two pairs at the top of the table:

| Rule | Support | Confidence | Lift |
| :--- | :---: | :---: | :---: |
| Coffee → cookies | 7/24 = 29.2% | 7/12 = 58.3% | 58.3 / 45.8 = 1.27 |
| Lotus tea → honey | 5/24 = 20.8% | 5/8 = 62.5% | 62.5 / 29.2 = 2.14 |

> [!EXAMPLE] Example 2: Comparing two pairs
> Coffee and cookies appear together mainly because **both sell well**. Lotus tea and honey are the pair with a real link: lotus tea buyers are 2.14 times as likely as usual to buy honey.


## 3. From rule to action

- **High lift:** suggest "add honey?" when a customer puts lotus tea in the cart, or sell them as a gift box.
- **Do not discount both items** if customers already buy them together. You only lose profit.
- **Test before you scale up:** measure the average order value of a group that sees the suggestion and a group that does not (Lesson 5.3).

> [!WARNING] 24 orders are too few
> This example is small so you can calculate by hand. With 5 shared orders, one order more or less changes the lift a lot. Real work needs thousands of baskets and a minimum support to remove rare pairs. With very many products, the Apriori algorithm skips rare item groups early to run faster.`,"1niq8b3mhnc":`> Lesson question: **a customer writes: "So fast! Ordered on Monday, arrived on Friday." A program counts the word "fast" and calls it praise. What do you call it?**

After this lesson, you can describe the steps of text mining, check results made by AI and keep data safe *(CLO1, CLO2, CLO4)*.

## 1. Turn words into a table

1. **Collect** comments and **remove identifying details** such as names, phone numbers and addresses.
2. **Clean:** make upper and lower case the same, remove odd characters, expand short forms ("ko" and "k" mean "no" in Vietnamese).
3. **Split into words.** Vietnamese is harder than English because one word can have two parts, such as "chat luong" (quality).
4. **Label:** topic (delivery, price, quality) and feeling (positive, negative, neutral).
5. **Summarize** into a table, then analyze it like structured data.

After the five steps, six comments become a table like this:

| Comment (made up) | Topic | Feeling |
| :--- | :--- | :---: |
| Lovely tea, will buy again | Quality | Positive |
| The box was dented, luckily the cookies were fine | Packaging | Negative |
| So fast! Ordered on Monday, arrived on Friday | Delivery | Negative (sarcasm) |
| A bit expensive but worth it | Price | Positive |
| Do you sell gift boxes? | Question | Neutral |
| 6 days and still nothing | Delivery | Negative |

> [!EXAMPLE] Example 3: Reading the comment table
> The table shows that both comments about delivery are negative. The action is to review the delivery company, not to change the product.

## 2. How to use generative AI properly

Tools such as ChatGPT, Claude or Gemini label text quite well and can write SQL and R. But they can **make up numbers that sound right**. Follow four rules:

1. **Let AI write the code and let the computer calculate.** Do not ask "what is the total"; ask for the SQL and run it yourself.
2. **Grade it:** label 100 randomly chosen comments yourself and compare with the AI's labels, using the confusion matrix from Lesson 4.2.
3. **Never paste personal data or company secrets** into a public tool.
4. **Record** which tool and prompt you used and what you changed.

> [!EXAMPLE] Example 4: How far can you trust the AI's labels?
> Your group reads 100 comments and finds 30 negative ones. The AI marks 28 as negative and is right about 24. Precision is 24/28 = 85.7% and recall is 24/30 = 80%. So the AI misses about one fifth of the complaints (often sarcasm), and the number of complaints in your report may be too low.


> [!TIP] Tell the story on one page
> You must tell your results to people who do not work with data. Use four sentences: **context** (what is going on), **finding** (the main number), **meaning** (why it matters), **request** (who does what, when). Add one chart and one customer quote.`,"16tifs93ydf":`> Lesson question: **your boss gives you a file of 20,000 phone numbers "bought from someone" and tells you to send ads. What do you answer?**

After this lesson, you can apply the main rules on personal data when you collect, analyze and share, and recognize an unfair model *(CLO4)*.

## 1. Personal data: basic and sensitive

The **Personal Data Protection Law, No. 91/2025/QH15,** has been in force since 1/1/2026, with details in Decree 356/2025/ND-CP. Personal data are information that identifies, or helps identify, a specific person.

- **Basic:** name, date of birth, phone number, address, image, digital accounts and so on.
- **Sensitive:** health, biometrics, location, political and religious views, bank account information, and also **data that track how people use social media and online services**. The last one is very close to the work of digital business.

## 2. Six rules for analysts

1. **Get clear consent for each purpose.** Silence is not consent (Article 9). A box ticked in advance does not count.
2. **Collect only what you need.** You do not need full birth dates if you only analyze age groups.
3. **Do not buy or sell personal data**, unless a law allows it (Article 7).
4. **De-identify before you analyze:** replace names with codes and remove phone numbers. You must not try to identify people again from de-identified data (Article 14).
5. **Answer customers on time.** Customers have the right to know, view, correct, withdraw consent and ask for deletion. Under Decree 356, you must confirm a request within 2 working days and carry out a deletion within 20 days (longer in some cases).
6. **Tell customers when a machine decides.** Decree 356 requires you to give notice of automated processing and let customers opt out.

> [!WARNING] Fines to remember
> According to EY's alert on Decree 330/2026/ND-CP (issued on 19/8/2026): illegal trade in personal data is fined 2 to 10 times the money earned from it; treating a customer's silence as consent is fined 50 to 70 million dong. Before you use this in real work, read the original text or ask a lawyer.

> Source: [Law 91/2025/QH15](https://thuvienphapluat.vn/van-ban/Bo-may-hanh-chinh/Luat-Bao-ve-du-lieu-ca-nhan-2025-so-91-2025-QH15-625628.aspx); [Decree 356/2025/ND-CP](https://thuvienphapluat.vn/van-ban/Quyen-dan-su/Nghi-dinh-356-2025-ND-CP-huong-dan-Luat-Bao-ve-du-lieu-ca-nhan-687428.aspx); [EY, 2026](https://www.ey.com/content/dam/ey-unified-site/ey-com/vi-vn/technical/tax/documents/ey-vn-decree-330-providing-sanctions-for-personal-data-protection.pdf)

## 3. Data are property

The **Data Law, No. 60/2024/QH15,** has been in force since 1/7/2025. Article 3 says that a data owner's rights over data are **property rights**. The law also describes **data exchanges**, where data and data products are traded, but data whose subjects have not consented may not be traded, unless a law says otherwise (Article 42). For a company, clean and legal data have value; data taken the wrong way are a risk.

> Source: [Law 60/2024/QH15, Official Gazette](https://datafiles.chinhphu.vn/cpp/files/vbpq/2025/01/luat60.pdf)

## 4. Legal does not always mean fair

> [!EXAMPLE] Example 5: An instalment approval model
> A shop uses old data to teach a computer to approve instalment plans. In the past, staff often refused customers from a remote district, so the computer learned this and keeps refusing them. Even without the "district" column, the postal code still gives it away.
> **How to check:** calculate the approval rate and the recall **for each group separately**. If there is a large gap that ability to pay does not explain, stop and fix the model.

> [!TIP] The front-page test
> Before you use data, imagine your action on the front page of a newspaper with your customers reading it. If you feel uncomfortable, do not do it, even if no law forbids it. Laws and tools change all the time, so each year take time to read the rules again and learn one new skill.

## Exercises and self-check

1. Of 100 orders, 40 have A, 25 have B and 20 have both. Find support, confidence and lift for "A leads to B".
2. Go back to the lesson question: write your answer to the boss in three sentences.
3. You want to post the shop's order table online for the class to practise. Which columns must you remove or change?


> **Answers:** **(1)** Support 20%, confidence 50%, lift 2. **(2)** For example: "I cannot use this file, because trading personal data is banned and these people have not agreed. The fine can be many times the money involved. I suggest we message customers who agreed to hear from us, and build a sign-up page with a gift to find new ones." **(3)** Remove names, phone numbers and addresses; replace customer codes with new ones; consider grouping dates into weeks, and round the amounts if an order is very unusual.`,"8c4duft2ci":"The four stages of data mining","1trgud4hu8a":"Define and collect; prepare; mine; evaluate and apply",v0tdknl1pv:Me,"5e6fd7yag7":"Of the orders with A, the share with B","2agg0l57qxu":"What does a lift of 1 mean?","1aiqvb2miss":"A and B are not linked","25kp0z0a0i3":"What is de-identification?","21ykbh9olyh":"Changing or deleting information so a specific person can no longer be recognized","1cox72wzru2":"A customer stays silent when asked for consent. Is that consent?","1cp8xlcflyu":"No (Article 9, Law 91/2025/QH15)",rv9h78z2mv:ze,"29dz695nvho":"To measure the AI's precision and recall",uukksgge5d:je,"15zkqo3y5ic":"Calculate the measures separately for each group of people","2gfs33aca0f":"Which method finds items that are often bought together?","1rmvkfa7946":"Association rules",pfucwwjyg9:Be,"1aiytjs1nfo":"Association rules use support, confidence and lift to find items that go together.","1bsucqzvy2n":"Under the 2025 Personal Data Protection Law, what does it mean when a customer is asked for consent and stays silent?",gz3tv1t1e2:_e,"1aqcyi2bgjx":"It counts as consent after 7 days",sy81urdkr0:He,"10exr9qsssd":"It counts as consent for every purpose","1lmes1dfnt4":"Article 9 says that silence or no reply is not consent.",hs4lvpiq75:Fe,hsmrb905hw:Ue,"22prmlq9nlj":"A and B are always bought together","18lrucg5wef":"Buyers of A buy B less than usual; the items may replace each other",xji1vd1rik:$e,"27246c5rjys":"A lift below 1 means that B is less likely than usual when A is present.","1a5ygzyygm8":'Why ask an AI for the SQL instead of asking it "what is the total revenue"?',fbnzmfpc62:Ye,gnzw8s81a1:Ge,"1saareyptd4":"Because then you need no data",ipjsleftff:Qe,"1jd6c2aj0v9":"A statement run on real data gives a result that can be repeated, and others can check each step.",yata2f9gxc:Ve,qklizygfke:"0.5",r3o56v7vfy:"2.5","7nsrsoavtl":"1.25","1scmvzw2quk":"2.0",yy3gpbnb2p:Xe,drq6zp8vue:Je,"1wfh11sj5s1":"Do it, but message only half of the list",w5fe62wg89:Ke,"1si5ybp5l9k":"Refuse, explain the legal risk and suggest finding customers who consent","1epjfc8b1je":"Sell the file to get the money back","12aedwyg9vh":"Trading personal data is banned unless a law allows it, and these people have not agreed. Suggesting another way helps your boss reach the goal.","1u9f91hl95o":'You cut the data in 20 ways and find exactly one "striking" result. What is the best next step?',"92p00jnikw":"Check it on new data and say that you tried 20 ways","1vqg7vygi6o":"Put it in the report at once as a sure finding","29hl2dnh561":"Cut the data in 20 more ways to be sure","1q5xsdqp38f":"Delete the ways that showed nothing and do not mention them",bjg3zriget:Ze,z8fc4eo94i:et,"1rh745ezgkm":"Keep it, because computers have no bias",ok9inqqp4l:tt,"41p51k40j5":"Refuse more city customers to balance it","9hwizjehik":"Stop using it to refuse automatically and look for the cause of the gap","2evlv45gcdk":"A model learns from old data and can repeat old bias. First prevent harm, then fix the data and evaluate by group.","1w7n62qaj8w":`> **AI use level: AI-1 (AI-assisted).** Your group may use AI for spelling, comments on structure and finding errors in statements. Do not use AI to write the analysis, create data or create references. State clearly: which tools you used, for what, and what you checked and changed.

## Requirements

Same group, weeks 5 to 7. Essay **How do data help a business decide?**, 12 to 15 pages, built on Assignments 1 and 2 *(CLO1, CLO2, CLO3, CLO4)*. It has five parts:

1. **Problem and questions** (about 2 pages): which business, which decision, three measurable questions.
2. **Data and cleaning** (about 3 pages): source, right to use, cleaning log, one paragraph on personal data.
3. **Analysis** (about 5 pages): description with SQL and charts, one model with a baseline and a test-set evaluation.
4. **Argument and recommendation** (about 3 pages): what supports it and what speaks against it, in money if possible, and an A/B test plan.
5. **Conclusion and reflection** (about 1 page): answers to the three questions, limits, and what the group will learn next.

**Sources:** at least 5, including one course book and one law about data. Use one citation style. List only sources your group has opened and read.

**Hand in:** the essay as a PDF, the file of statements, de-identified data (or a link to the open dataset) and the work table.

**Before you hand it in, check three things:** every number can be traced to a statement; every chart has a unit and a source; the recommendation answers the decision in part 1.

**About grading:** the criteria follow the group essay rubric in the syllabus. The page counts, minimum number of sources and model requirement are suggestions of this open course. If your lecturer asks for something else, follow your lecturer.`,eapvblvdon:nt,"1rwf2e8tu2t":"All five parts, connected to each other, of sensible length.","1dow93b9b18":"Content of each part (CLO1, CLO2)","1gk0rts0wtl":"Data with a source and a right to use, a cleaning log, correct description and model, evaluation on a test set.","23wx17xmdxn":"Argument (CLO3)",xekd2uwvyo:ot,"1aj2y7smgue":"Conclusion and responsibility (CLO3, CLO4)",ydetgjxhtd:at,vz0d201tib:st,kjwlufj5bi:rt,"2a69lszo9wl":'Which analysis answers "What happened?"',j8ef0kvtns:it,lgw3lqglk9:ht,"2aabtsjvvbh":"Data lake",pqd6c2v9nx:lt,"170fij5790x":"Dashboard","2dczlnlikui":"Test set","16rrfdriayx":"A warehouse holds cleaned data in tables; a lake keeps raw data.","6oc6h0uams":"Which SQL function removes extra spaces at both ends of a text?","227xh41ae6p":"TRIM removes spaces at both ends. UPPER changes to capitals and SUBSTR cuts out part of a text.","1q58bbc8td2":"Which data are sensitive under Decree 356/2025/ND-CP?","15sd9o9azv4":"Birth name","13t7xcyeh7":"Nationality",l2f0vf9a8p:dt,"1qgx5gf8lzz":"A person's location from positioning services","4965y1yeu1":"Name, nationality and date of birth are basic data. Location, health and biometrics are sensitive.","1d8t5sgeku3":"Why is mean income usually higher than median income?",tdp7h04ftk:ct,"1epqeoxw8fj":"A few people with very high incomes pull the mean up",t92hok07d1:ut,"7u60e42l4c":"The median cannot be used for money","1x3y949p59z":"The mean reacts to outliers, while the median depends only on the middle position.","3h41nxgpiz":"Which statement finds the revenue of each channel from sales?",avne778o7a:mt,"29asvjxq0bi":'Before you run k-means on "orders" and "amount", which step matters most?',"98rdspvae1":"Scale the two variables","21yqkyh3fao":"Sort customers by name",w5ok5jibd5:pt,"45ol7qz5xi":"Delete the customer who buys the most","1rwkh8f5nnj":"Without scaling, the variable with large units dominates the distance.","1qvfqrd1nya":"A model has a very small training error but a very large test error. What is this called?","2fhvii4gbn7":"Underfitting","8jk8egv2l9":"De-identification","1ijwn8c55d9":"Seasonality",fttqnefgph:gt,"1be0hx9u4rl":"The model has memorized the noise in old data, so it fails on new data.",pprbgze00k:ft,"1kn37gmx9ag":"Take the mean of the two figures","16130es78qe":"Ask each side how they define revenue",luvbecparo:yt,rpsfc8vebl:wt,"1svh3mlzr94":"One may count at the order and the other at the payment. Agree on the definition before you compare.","1lzvwu3gbye":"Why should you replace customer names with codes before you send data to analysts?",d8ziurh2wn:bt,"125otrvaq5j":"To make the model always right","152kcye4n3z":"So that you never need customers' permission in any case","1i1t1c7q56f":"To lower the risk of revealing identities while analysis is still possible","17t4cx1qbw8":"Analysis rarely needs names. Fewer identifying details mean less harm if the file leaks, but the law still applies.","2c40gbtvvnz":"A table has 500 rows, 480 different customer codes and 20 rows with an empty city. Which statement is right?","1d51n2mz4t3":"COUNT(city) is 500 and no code is repeated",tseitopwgs:vt,cm63sxxlur:kt,"27535o8sgvq":"The table has no errors","6vcnpxj5f0":"COUNT skips empty cells: 500 - 20 = 480. There are 500 rows but only 480 codes, so some codes appear more than once.","1blndr6jgag":"Orders rose 25% but the average order value fell 20%. What happened to revenue?",rrv5pk0hr6:Tt,"2bhzxcp537":"Down 5%",pduowq3dlv:At,"1q4i21i21p4":"1.25 × 0.80 = 1.00. The two changes multiply; they do not add.","150l863hmx2":"A model flags 60 transactions and is right about 45. There are 90 fraud cases in total. What is the recall?","1v3jaqeptn2":"Recall = 45/90 = 50%. The figure 45/60 = 75% is precision.","3zo7ql4skj":"A regression gives $\\hat{y} = 15 + 4x$, with x from 1 to 8. Predict for x = 5. Should you use it for x = 50?","1hmb7gj8q6j":"35; yes, because the formula holds for every x",yrw29jkiiz:Ct,kik8ijykqq:xt,"1xlre4xpnbg":"19; yes, because a larger x is more accurate","76w6t6c9tc":"15 + 4 × 5 = 35. The relation may change when x goes far beyond what was observed.","2afnh1cntub":'A shop wants to know "does our promotion work?" Which question can be measured?',"1b61hycast":"Do customers like promotions?",gyicmaurle:Et,ybxw0a6579:St,"272jdrt05jl":"In November, was the average order of customers with a code higher than that of customers without one?",ohh22u2o7k:Lt,"1w9zsth7scl":"A gift costs 20 thousand dong, makes 10% of those about to leave stay, and each brings 500 thousand in profit. Should you give it to a customer with a 30% chance of leaving?","1cqlqah1q6n":"No, because the expected benefit is 15, below the cost of 20","1fwl18wfsw1":"Yes, because 500 is more than 20","26kfwcowfcu":"Yes, because 30% is quite high","1wphlu20d80":"No, because the probability must be above 50%",pliu7v0vls:qt,"2bq4ic77x4w":'"Bread leads to milk" has a lift of 2.3 and support of 12%. What should you try first?',"5h5gn6p7w0":"Stop selling milk","1btmjwqdtun":"Suggest milk when customers choose bread, then measure order value with an A/B test","1qfocl0cd36":"Cut both prices by 50% at once","97pw8srn1x":"Conclude that bread causes customers to buy milk",k0znvoevbb:It,"1lxlevuenav":"A bar chart in a report has a vertical axis starting at 900: 950 last year and 1,000 this year. What is the real growth?","2820gkhsctp":"100%, because this year's bar is twice as tall","16gyfr99bbg":"About 50%, because the gap is 50",ito9pzh0b:Nt,"1stjwhqtp9p":"It cannot be calculated because data are missing",jbtx8qfmj4:Ot,"2a6eq3mljci":"You find that you deleted 200 rows by mistake while cleaning, and the report has gone to your boss. What should you do?","2gj6vvkg5fo":"Say so at once, redo it from the original and send a corrected version with an explanation","1r8sxnh6dkv":"Stay silent, because maybe nobody will notice","1s00wnz4kjv":"Fix it quietly in next month's report","1ssgk9xbumc":"Say that the software had an error",rzpwb6izht:Wt,coros4hdwn:Rt,"1xrrhc97bg4":"Paste the whole file with names and phone numbers to save time","5e0h91xwq0":"Trust every label because the AI reads a lot","1hfdci3dfzf":"Tell nobody that you used AI","27xmi65ktev":"Remove names and phone numbers, check a sample of labels yourself and state what the AI did","5on9q5t06s":"Protect the people who wrote the reviews, measure how right the AI is, and be open about your method.",g4efrsvod6:Pt,"1bu8cqfrpu2":"Welcome to Big Data Analytics in Business (079781)!","1b73krxtdoz":"The course has 6 chapters over 7 weeks and follows syllabus 079781. Read the study guide, load the practice dataset into SQLite Online, then go to Chapter 1. You can ask questions in the Q&A section of each lesson."};export{e as a4vwmchm34,mt as avne778o7a,a as ay7h3qtom3,J as bdnzn3kgel,G as bft34bz0bg,Ze as bjg3zriget,P as blwexgmmg5,Pe as bnpkssefz5,C as bqfykdx4h2,ce as byd72oe7r1,V as c0rbh5a0md,t as c5iz8hxzsf,F as ci757ypgfu,kt as cm63sxxlur,h as coc6mmnqu8,Rt as coros4hdwn,Re as czuaqk6ouw,bt as d8ziurh2wn,zt as default,Je as drq6zp8vue,se as dwlew56nxg,nt as eapvblvdon,re as edgtwemhmp,pe as f2m3rh1kmm,Ye as fbnzmfpc62,Ne as fgxd6x61na,H as fp1odbvdr8,gt as fttqnefgph,Q as fv4voqmpkx,Pt as g4efrsvod6,q as g5w9rb2ny8,g as gc3ky283td,Ie as glglw87b8q,Ge as gnzw8s81a1,E as gr7hakzkxu,w as gr80i4m9om,R as gwi4tigzrp,Et as gyicmaurle,_e as gz3tv1t1e2,te as h5f6eklzfz,u as hrgtlgqfpi,Fe as hs4lvpiq75,Ue as hsmrb905hw,be as hyw36bqrk2,ee as if2zo8mdvh,fe as ifcmtijfon,Qe as ipjsleftff,l as irbrxy9g77,Nt as ito9pzh0b,he as j2rbhh7ory,A as j6e40o92ov,it as j8ef0kvtns,z as j8jct4g1z5,Ot as jbtx8qfmj4,j as jeazkk6xdk,ue as jn211wakaq,Ee as jrcenuo84m,It as k0znvoevbb,Oe as k2g2amxj09,ae as k4ey64r17l,le as ke4d9nprqg,xt as kik8ijykqq,rt as kjwlufj5bi,ke as klaab7zn7x,dt as l2f0vf9a8p,f as l2hvtpupsj,We as l5whsog5k4,o as lcud0z6ldq,ht as lgw3lqglk9,p as lh7ksg753w,yt as luvbecparo,qe as m3b337k2cy,T as m75vknsbta,ne as mc0hm2h6w,Z as mk8ks6vdt0,Le as nb2e0mvzss,m as nc0uc79t2h,Te as nqk8031a48,Lt as ohh22u2o7k,tt as ok9inqqp4l,xe as oktstm85ic,v as osp6vv37k,d as ox02j57a84,At as pduowq3dlv,Be as pfucwwjyg9,oe as pj35a3qjyl,qt as pliu7v0vls,ft as pprbgze00k,lt as pqd6c2v9nx,O as q24camqkrk,Ce as q34lhynnka,N as qbuge192n7,Dt as qklizygfke,$ as qtn64aerlz,M as qw78gi3lgy,Mt as r3o56v7vfy,I as regxwu81nm,_ as rnrl0x7wwf,wt as rpsfc8vebl,y as rq1mycov6d,Tt as rrv5pk0hr6,ye as rtyyf3rdqu,ze as rv9h78z2mv,Wt as rzpwb6izht,ve as sd9jum1co9,me as sfdtm77gsf,He as sy81urdkr0,S as t5xvzz6fhm,ie as t8u57td8bm,ut as t92hok07d1,ct as tdp7h04ftk,r as tggh1xm902,s as tmoxrtjwjz,vt as tseitopwgs,b as tsytgb3rrr,Y as ummw88jkps,K as upnlakwr28,je as uukksgge5d,Me as v0tdknl1pv,Se as v18f9p8pgj,D as vgsbcd0lod,De as vyw9z7e3gt,st as vz0d201tib,Ke as w5fe62wg89,pt as w5ok5jibd5,c as whoycwt74p,we as wl0tuz03gl,ge as x5db16gzi2,i as x8olpeh15m,ot as xekd2uwvyo,$e as xji1vd1rik,X as xkcdxgttao,L as xlhryj1xhz,B as xno0d2qda3,U as xwwqbesc5y,k as y0yc0zutu1,Ve as yata2f9gxc,St as ybxw0a6579,at as ydetgjxhtd,x as yh6hkothau,Ct as yrw29jkiiz,Xe as yy3gpbnb2p,W as yzv2x83ong,n as z5n0y81tid,et as z8fc4eo94i,Ae as z8tjwzdy7h,de as zv59f28jem};

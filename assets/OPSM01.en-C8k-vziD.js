const e="The textbook [Operations Management](https://ecampusontario.pressbooks.pub/opsmgmt/) by Azim Abbas and Seyed Goosheh, licence CC BY-NC-SA 4.0. Read the chapter on the same topic after each lesson and do extra exercises with solutions.",t="How does multifactor productivity differ from single-factor productivity?",n="What are the five objectives of operations?",o="The number of customers in the system equals the arrival rate times the average time each customer stays.",a="Chase demand, or keep production level and use inventory to make up the difference.",s="Inputs",i="Outputs",r="A process has three steps of 30, 50 and 20 seconds, with one person at each step. The maximum output per hour is:",h="The slowest step takes 50 seconds. 3,600 divided by 50 = 72 products.",d="Which feature makes an empty seat on a flight a loss that can never be recovered?",c="Services have no process",l="Customers do not take part in services",u="Once the plane takes off, the empty seat cannot be sold on another day.",m="rose by 5%",p="It was 200 and is now 2,280 divided by 12 = 190 products per person. 190 divided by 200 = 0.95, a fall of 5%.",f="Buy a faster sealing machine",g="Reduce the time to make each cup",y="Add more tables",w="agree at once to raise productivity",b=`> Question for this lesson: **the forecast has mostly been below actual sales for five weeks, though each time only by a little. Does the model need fixing?**

After this lesson you can forecast with one causal factor and know when a model can no longer be trusted *(CLO2, CLO3, CLO5)*.

## 1. Causal forecasting with regression

A time series looks only at its own past. **Regression** asks: which factor moves sales? It may be price, advertising, temperature, income or the number of new homes built.

The formula is the same as the trend line in Lesson 2.2, but $x$ is now the causal factor instead of time.

> [!EXAMPLE] Example 1: Advertising and sales
> **Advertising spend x (million dong):** 1, 2, 3, 4, 5. **Sales y (hundred products):** 12, 14, 19, 20, 25.
> **Averages:** x is 3, y is 18. **Numerator:** 12 + 4 + 0 + 2 + 14 = 32. **Denominator:** 10.
> **Slope:** b = 3.2. **Intercept:** a = 18 − 3.2 × 3 = 8.4.
> **Spending 6 million dong:** 8.4 + 3.2 × 6 = 27.6, which is 2,760 products.
> **Reading the result:** within the observed range, 1 million dong more advertising goes with 320 more products.
> **Limit:** the value 6 is outside the range 1 to 5, so treat it with caution.

## 2. Correlation and goodness of fit

The **correlation coefficient** $r$ lies between −1 and 1 and shows how closely two variables move together. The **coefficient of determination** $r^2$ shows what share of the variation the model explains.

With the data in Example 1, $r$ is 0.983 and $r^2$ is 0.966. About 97% of the variation in sales goes with advertising spend. The **standard error of the estimate** is 1.1 hundred products, which shows how far the points usually lie from the line.

**Correlation is not causation.** Ice cream sales and drownings both rise in summer. Both are due to hot weather, not to each other. Before trusting a model, ask: what mechanism links these two variables? Is there a third factor? Are five data points enough? For real work, use at least a few dozen points.

## 3. Four error measures

The error is the actual value minus the forecast.

| Measure | Calculation | Strength |
| :--- | :--- | :--- |
| MAD | Average of absolute errors | Easy to understand, same unit as the product |
| MSE | Average of squared errors | Punishes large errors heavily |
| MAPE | Average of percentage errors | Allows comparison between products |
| Bias | Sum of signed errors | Shows a forecast leaning to one side |

MAPE cannot be used when a period has zero sales, and it becomes very large when sales are small.

## 4. The tracking signal

$$\\text{Tracking signal} = \\frac{\\text{Sum of signed errors}}{\\text{MAD}}$$

A signal near 0 means the errors go up and down and cancel out. Many companies set limits from −4 to 4. Beyond the limit, the model is **leaning to one side** and needs fixing.

> [!EXAMPLE] Example 2: Five weeks of low forecasts
> **Forecast each week:** 100. **Actual:** 102, 98, 106, 108, 111.
> **Errors:** 2, −2, 6, 8, 11. **Signed sum:** 25. **Sum of absolute values:** 29.
> **MAD:** 29 divided by 5 = 5.8. **MSE:** (4 + 4 + 36 + 64 + 121) divided by 5 = 45.8.
> **MAPE:** about 5.4%, which looks good at first sight.
> **Tracking signal:** 25 divided by 5.8 = 4.3, beyond the limit of 4.
> **Conclusion:** demand is rising and the model does not know it. A trend component is needed.

That answers the opening question. Small errors **in the same direction** are more dangerous than larger errors that cancel out, because the shortage adds up week after week.

## 5. Using forecasts responsibly

- **Give a range, not just one number.** Saying "between 90 and 120, most likely 105" helps others prepare better.
- **Do not bend the forecast to please your boss.** A target is what we want, a forecast is what we believe. Keep the two numbers separate.
- **Link the forecast to capacity.** Growth of 8% a year for 5 years means demand 1.47 times as large. Chapter 3 uses that number to decide capacity.
- **Protect customer data.** A forecast needs quantities, rarely the names of buyers.

> [!WARNING] Common exam mistakes
> **Subtracting actual from forecast.** The usual convention is actual minus forecast. The opposite sign leads to a wrong conclusion about bias.
> **Using simple exponential smoothing for a seasonal series.** The result is always one beat late.
> **Forgetting to check the sum of the seasonal indices.** Four quarters must add up to 4.
> **Seeing a high correlation and concluding it is the cause.**

## Practice and end-of-chapter check

1. The forecast for this period is 200, the actual is 220, the smoothing constant is 0.2. What is the next forecast?
2. The forecast for the year is 1,200 products and the seasonal index of quarter 2 is 1.15. What is the forecast for quarter 2?
3. The sum of signed errors is −18 and MAD is 6. What is the tracking signal, and is it beyond the limit of 4?

*Answers: (1) 200 + 0.2 × 20 = 204. (2) 300 × 1.15 = 345 products. (3) −3, not beyond the limit, but the forecast is running above actual values.*

---

### Open resources for further reading
- [LibreTexts, Forecasting (Drane and Faramarzi)](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/03%3A_Forecasting).
- [Forecasting: Principles and Practice (Hyndman and Athanasopoulos)](https://otexts.com/fpp3/), a free online book.`,v="Because stock ran out. Customers wanted to buy but could not, so they were not recorded.",k="How does independent demand differ from dependent demand?",T="What is the exponential smoothing formula?",x="That period is 30% above the average.",A="Customer survey",q="Delphi hides respondents' names to avoid the influence of rank, then repeats over several rounds.",C="Sales in the last three months were 240, 260 and 280. The 3-month moving average for next month is:",E="The forecast this month is 500, the actual is 460 and the smoothing constant is 0.25. The forecast for next month is:",S="the forecast is persistently above actual values",j="keep the forecast of 900, record the target of 1,200 separately and explain how to close the gap",P="What are the five types of production process?",L="How does utilisation differ from efficiency?",M="What is the break-even formula?",O="What is EMV?",I="What does EVPI tell you?",z="The most you should pay for perfect information about the future.",W="Project",$="Batch",D="Continuous",F="Continuous processes such as cement and electricity use specialised equipment and hardly ever change models.",B="Machine A has a fixed cost of 100 million dong and a variable cost of 50 thousand dong. Machine B has a fixed cost of 260 million dong and a variable cost of 30 thousand dong. The two are equal at a volume of:",H="5,200 products",Q="16,000 products",R="(260 − 100) million divided by (50 − 30) thousand = 8,000 products.",N="Certain of the probabilities",V="Maximin compares the worst outcome of each option and picks the least bad one.",X="A service counter is busy 95% of the time and customers arrive at random. The most likely result is:",_="How does the centre of gravity method find a coordinate?",G="Sum the coordinates times the quantities, then divide by the total quantity.",U="How does the gravity model measure a shop's attraction?",Y="A sugar cane mill is usually located near:",J="360 divided by 90 = 4 thousand dong per product. Always compare the cost per product, not the wage.",K="Shop M is 900 m² and 3 km from customers. Shop N is 400 m² and 2 km away. Under the gravity model, the probability that customers choose M is:",Z="Try changing the weights and visit the sites",ee="The gap is too small compared with the subjective part of the method. Sensitivity and reality must be checked.",te="Environmental compliance is a mandatory condition. Its cost must be in the comparison from the start.",ne="All members attend the observation and discussion sessions, complete their share and meet deadlines.",oe="How does a product layout differ from a process layout?",ae="A product layout places machines in the order of the steps. A process layout groups machines of the same kind.",se="How is the minimum number of stations calculated?",ie="Process layout",re="A day has 25,200 seconds of work and 420 products are needed. The cycle time is:",he="60 seconds",de="Total task time is 260 seconds, cycle time is 50 seconds and 6 stations are used. Line efficiency is closest to:",ce="Group X is picked 300 times a day and group Y 100 times. The near zone is 10 m from the door, the far zone 40 m. The best placement has a total one-way distance of:",le="20,000 m",ue="Why can a plant turn out one product a minute when each product needs 3 labour hours?",me="Because many products are being made at the same time at many stations",pe=`> Question for this lesson: **the warehouse is already crammed, yet every week customers ask for items that are out of stock. Is the problem the quantity or the way it is managed?**

After this lesson you can classify inventory and calculate the economic order quantity *(CLO1, CLO5)*.

## 1. What is inventory for, and what does it cost?

Inventory helps meet changing demand, avoid production stops, buy at a good price and guard against price changes. The price to pay consists of four kinds of cost:

- **Purchase cost:** the unit price times the quantity.
- **Ordering cost** (or machine setup cost if you make the item): the cost of each order, receipt and inspection. Symbol $S$.
- **Holding cost:** tied-up capital, storage, insurance, damage, going out of fashion. Symbol $H$, per unit per year.
- **Shortage cost:** lost revenue, lost customers, stopped lines. Hard to measure but often the largest.

Ordering often in small lots costs more in ordering. Ordering rarely in large lots costs more in holding. The task is to find the balance point.

## 2. Two control systems

| | Continuous review | Periodic review |
| :--- | :--- | :--- |
| When to order | When stock reaches the reorder point | On a fixed day, for example Monday |
| How much to order | A fixed quantity | Enough to fill up to the target level |
| Advantage | Lower risk of shortage, less safety stock | Easy to combine orders, little monitoring |
| Suits | Important items with barcodes | Cheap items, many items from one supplier |

## 3. ABC classification

Not every item deserves the same attention. **ABC classification** ranks items by **annual usage value**, which is annual demand times unit price.

> [!EXAMPLE] Example 1: Classifying 10 items (unit: million dong a year)
> **Total usage value:** 1,000.
> **Group A:** 2 items worth 750, so 20% of the items hold 75% of the value. Count weekly, forecast carefully, work closely with suppliers.
> **Group B:** 3 items worth 180, or 18% of the value. Check monthly.
> **Group C:** 5 items worth 70, or 7% of the value. Check quarterly, order large lots to save effort.
> **Exception:** a cheap screw belongs to group C, but if its absence stops the machine it must be watched like group A.

That answers the opening question. The warehouse is full of slow-moving group C items while group A items are not watched. The problem is the **mix**, not the total quantity.

**Cycle counting** means counting a few items every day instead of closing to count everything at the end of the year. The records then stay close to the truth and errors are found early.

## 4. Economic order quantity (EOQ)

This is the basic model of the continuous review system. **Assumptions:** demand is steady and known, delivery time is fixed, the whole order arrives at once, there is no discount and no shortage.

$$TC = \\frac{D}{Q} S + \\frac{Q}{2} H, \\quad Q^* = \\sqrt{\\frac{2DS}{H}}$$

$D$ is annual demand, $Q$ is the quantity per order. At $Q^*$, ordering cost equals holding cost.

> [!EXAMPLE] Example 2: How much should the shop order each time? (costs in thousand dong)
> **Data:** demand 1,000 units a year, cost per order 100, holding cost 20 per unit per year.
> **EOQ:** the square root of (2 × 1,000 × 100 divided by 20) = the square root of 10,000 = 100 units.
> **Number of orders:** 10 a year. **Cost:** ordering 1,000 plus holding 1,000 = 2,000.
> **If 150 units are ordered:** ordering 666.7 plus holding 1,500 = 2,166.7, only 8.3% more.
> **Meaning:** being 50% off costs only about 8% more. Round to full boxes or truckloads without worry.

This robustness is very useful: cost estimates only need to be roughly right. On the other hand, to order small lots cheaply you must **reduce the cost per order**, for example with automatic ordering.

> [!TIP] Vietnam perspective
> On 30/09/2026 The Gioi Di Dong held inventory of **35,054 billion dong**, up 7,787 billion since the start of the year. The provision for price declines was 776 billion dong, compared with 609 billion at the end of 2025. It makes sense for a retail chain to build stock before the year-end shopping season. The provision is a reminder that phones lose value when kept too long, and that is part of the holding cost too.
> Source: [Viet Bao, November 2026 (in Vietnamese)](https://vietbao.vn/buc-tranh-tai-san-hon-107000-ty-dong-cua-the-gioi-di-dong-co-gi-dang-chu-y-613623.html)`,fe=`> Question for this lesson: **a customer orders 100 tables for week 8. In which week must screws be ordered, and how many?**

After this lesson you can build a material requirements table from a production plan *(CLO1, CLO5)*.

## 1. Why a different approach?

EOQ is for **independent** and fairly steady demand. Screws, table legs and table tops have **dependent** demand: once the number of tables is known, the number of screws is known exactly. They are also needed in bursts, not evenly. Using EOQ for them leaves you with both too much and too little.

**Material requirements planning (MRP)** needs five inputs:

1. **Master production schedule:** what to make, how many, in which week.
2. **Bill of materials (BOM):** what one product contains and how many of each.
3. **Stock on hand** and safety levels.
4. **Orders already on the way.**
5. **The lead time** of each item.

One wrong figure makes the whole table wrong. Good systems require inventory records that are about 99% accurate.

## 2. The calculation

$$\\text{Net requirement} = \\text{Gross requirement} - \\text{Usable stock} - \\text{Scheduled receipts}$$

Calculate from the final product down, level by level. Then **step back** by the lead time to find the week in which to release the order.

> [!EXAMPLE] Example 1: 100 tables for week 8
> **Each table:** 1 top, 4 legs. **Each leg:** 2 screws.
> **Stock:** 20 tables, 30 tops, 50 legs, 100 screws. **Lead times:** table assembly 1 week, top 1 week, leg 2 weeks, screw 1 week.
> **Tables:** 100 − 20 = 80, start assembly in week 7.
> **Tops:** 80 − 30 = 50, needed in week 7, order in week 6.
> **Legs:** 80 × 4 − 50 = 270, needed in week 7, start making in week 5.
> **Screws:** 270 × 2 − 100 = 440, needed in week 5, order in week 4.
> **Note:** screws are based on the 270 legs that **still have to be made**, not on 320 legs.

That answers the opening question: order **440 screws in week 4**. One week late on the screws makes the whole order late.

## 3. Choosing the lot size

- **Lot-for-lot:** order exactly what is needed. No inventory, many setups.
- **Period grouping:** one order covers several weeks.
- **Cost balancing:** keep adding weeks until holding cost is about equal to setup cost.

> [!EXAMPLE] Example 2: Four weeks, three ways to order (unit: thousand dong)
> **Net requirements for four weeks:** 30, 40, 20, 50. Each order costs 100, holding one unit for a week costs 1.
> **Lot-for-lot:** 4 orders = 400, no holding. Total 400.
> **Group two weeks:** 2 orders = 200. Hold 40 units for one week and 50 units for one week = 90. Total 290.
> **Group all four weeks:** 1 order = 100. Hold 40 + 20 × 2 + 50 × 3 = 230. Total 330.
> **Choose** to group two weeks. If the cost per order falls to 20, lot-for-lot costs only 80 and becomes the best.

## 4. Extending the MRP system

- **Closed-loop MRP:** checks whether the workshop has enough capacity. If it is overloaded, change the schedule and calculate again.
- **MRP II:** adds labour, money and machine hours to the plan.
- **DRP:** uses the same logic for a network of warehouses and shops.
- **ERP:** links materials with sales, accounting and personnel on one database.
- **Just in time (JIT):** the next step pulls what it needs from the previous step, with very low inventory. It needs reliable suppliers.

JIT exposes problems that inventory hides, but it also breaks easily when the supply chain is cut. After recent disruptions, many companies hold more reserves of parts that are hard to replace and look for a second supplier.

**Software cannot replace a process.** ERP projects often fail because the base data is wrong and users were not consulted. Clean up the bills of materials and stock records before buying software.

## 5. Responsibility in inventory

Expired goods must be destroyed under the rules, not relabelled for sale. Recording more inventory than exists to improve a report is fraud. When essential goods such as medicines run short, give priority to those who need them most and tell customers early.

> [!WARNING] Common exam mistakes
> **Mismatched time units in EOQ.** If demand is per year, holding cost must also be per year.
> **Forgetting the purchase cost when looking at a discount.**
> **Passing gross requirements down the levels and forgetting to subtract stock at the level above.**
> **Multiplying the standard deviation by the lead time in days.** Multiply by the **square root** of the number of days.

## Practice and end-of-chapter check

1. Demand is 3,600 units a year, the cost per order 50, the holding cost 4. What is the EOQ?
2. Sales are 30 units a day, lead time 4 days, safety stock 20. What is the reorder point?
3. You need 60 bicycles and have 10. Each has 2 wheels, and 25 wheels are in stock. How many more wheels are needed?

*Answers: (1) the square root of 90,000 = 300 units. (2) 120 + 20 = 140 units. (3) 50 × 2 − 25 = 75 wheels.*

---

### Open resources for further reading
- [Operations Management (Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), the chapters on inventory and MRP.
- [MIT OpenCourseWare, Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/), the inventory part.`,ge="Annual usage value, which is annual demand times unit price.",ye="What happens at the economic order quantity?",we="When should one more unit of one-season goods be stocked?",be="When the probability of selling it is not lower than ML divided by the sum of MP and ML.",ve="How is the net requirement calculated?",ke="In ABC classification, group A contains items that:",Te="are many in number but low in value",xe="Group A is usually about 10% to 20% of the items but holds most of the annual usage value.",Ae="Demand is 2,000 units a year, the cost per order 80 and the holding cost 8 per unit per year. The EOQ is:",qe="40,000 units",Ce="300 units",Ee="260 units",Se="A gift box costs 80, sells for 120, and leftovers are thrown away (thousand dong). Stock one more box when the probability of selling it is at least:",je="200 cabinets must be delivered and 40 are in stock. Each has 3 drawers, and 80 drawers are in stock. The net requirement for drawers is:",Pe="160 cabinets must be made. 160 × 3 = 480, minus 80 leaves 400 drawers.",Le="give it to staff and record nothing",Me="Which job goes first, who does it, on which machine and when it starts.",Oe="What does a critical ratio below 1 mean?",Ie="The job will be late unless it speeds up.",ze="How does Johnson's rule place jobs?",We="Matching each person with one job so that total cost is lowest.",$e='SPT stands for "shortest processing time".',De="9.0 days",Fe="The sequence is 1, 3, 5. They finish at 1, 4, 9. The average is 14 divided by 3 = 4.67.",Be="Today is day 5. An order is due on day 17 and has 10 days of work left. The critical ratio is:",nn="1.7",He="0.83",on="0.5",Qe="An assignment problem has 5 jobs and 4 workers. What must be done before using the Hungarian method?",Re="Add a dummy worker with cost 0",Ne="Double all the costs",Ve="Add two columns together",Xe="let the nurse swap shifts with colleagues",_e="Fatigue raises medical errors and violates the right to rest. Rest must be a constraint, not an option.",Ge=`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content, calculations and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements

A group of 3 to 5 people chooses **one operations problem** from Chapter 5, 6 or 7 and solves it for a real place or a realistic situation *(CLO1, CLO2, CLO5)*. You may keep using the place from the discussion assignment.

**Choose one of three directions:**

1. **Layout:** reduce walking distance or balance a line.
2. **Inventory:** classify at least 15 items by ABC, and calculate the EOQ and reorder point for two group A items.
3. **Scheduling:** sequence at least 6 jobs with three rules, or assign jobs to at least 4 people.

**The presentation lasts 10 to 12 minutes and has four parts:**

1. **The current state** in figures and drawings.
2. **The calculation**, clear enough for listeners to repeat it.
3. **A before-and-after comparison** in time, distance or money.
4. **Limits:** which wrong assumption would change the conclusion, and who is affected.

Every member must speak and answer at least one question.

**How to submit:** paste the links to the slides, the spreadsheet and the presentation video (viewing allowed), with a summary of 200 words.`,Ue="Covers the current state, the calculation, the before-and-after comparison and the limits.",Ye="A suitable method, correct calculations, data with sources or clearly marked as assumptions.",Je="Structure",Ke="A clear opening, body and conclusion that link together logically.",Ze="Visual quality",et="Slides with little text, drawings and charts that are easy to read.",tt=`> Question for this lesson: **a water filling machine is set to 500 ml. The latest sample has an average of 499 ml. Should the machine be stopped and adjusted?**

After this lesson you can build a control chart and tell a stable machine from one that meets requirements *(CLO1, CLO4)*.

## 1. Two kinds of variation

No two bottles are exactly alike. **Random variation** is always present and comes from many small causes. **Special variation** has a clear cause, such as a blocked nozzle or a new operator who is not used to the machine.

Adjusting the machine because of random variation makes the result **worse**. **Statistical process control (SPC)** helps you know when to act and when to leave things alone.

## 2. Control charts

Two charts usually go together: the **mean chart** shows whether the level has shifted, the **range chart** shows whether the spread has grown.

$$UCL = \\bar{\\bar{X}} + A_2 \\bar{R}, \\quad LCL = \\bar{\\bar{X}} - A_2 \\bar{R}$$

$\\bar{\\bar{X}}$ is the average of the sample means, $\\bar{R}$ is the average range. $A_2$ comes from a table by sample size: 0.729 for samples of 4, 0.577 for samples of 5.

> [!EXAMPLE] Example 1: Charts for the water filler (unit: ml)
> **Take 20 samples of 5 bottles each.** Grand mean 500, average range 6.
> **Limits for the mean:** 500 ± 0.577 × 6, which is from 496.54 to 503.46.
> **Upper limit for the range:** 2.114 × 6 = 12.7. The lower limit is 0.
> **A new sample with a mean of 499:** inside the limits, **do not adjust the machine**.
> **Another sample with a mean of 495.8:** below the lower limit, stop and look for the cause.

That answers the opening question. But points inside the limits are not enough. Look for a cause also when there are **unusual patterns**: about 8 points in a row on the same side, 6 points in a row all rising, or points that go up and down with the shift.

**Count data** uses other charts: a **p-chart** for the share of defective products, a **c-chart** for the number of defects per unit, for example scratches on one door.

## 3. Stable does not mean capable

**Control limits** are the voice of the process itself. **Specification limits** are set by the customer or the design. The two are different. Capability indices connect them:

$$C_p = \\frac{USL - LSL}{6\\sigma}, \\quad C_{pk} = \\min\\left(\\frac{USL - \\mu}{3\\sigma}, \\frac{\\mu - LSL}{3\\sigma}\\right)$$

> [!EXAMPLE] Example 2: Is the machine capable? (unit: ml)
> **The customer requires:** from 490 to 510. **Estimated standard deviation:** 6 divided by 2.326 = 2.58.
> **Cp:** 20 divided by (6 × 2.58) = 1.29. At least 1.33 is usually wanted, so the machine is close.
> **When the mean is exactly 500:** Cpk is also 1.29.
> **When the mean drifts up to 504:** Cpk = (510 − 504) divided by (3 × 2.58) = 0.78.
> **Meaning:** the spread has not changed, but being off centre pushes many bottles over the limit. Centre the machine first, then look for ways to reduce the spread.

**Six Sigma** is an improvement programme that aims for a very low number of defects in five steps: define, measure, analyse, improve, control.

## 4. The seven quality tools

| Tool | Question it answers |
| :--- | :--- |
| Check sheet | Which defects, how many, where? |
| Pareto chart | Which defect should be fixed first? |
| Cause-and-effect diagram | What could be the cause? |
| Flowchart | How does the process really run? |
| Histogram | How are the measurements spread? |
| Scatter diagram | Are two factors related? |
| Control chart | Is the process stable? |

> [!EXAMPLE] Example 3: Pareto for a garment workshop
> **200 defects in a month:** crooked seams 90, loose threads 60, stains 25, wrong size 15, other 10.
> **Cumulative share:** 45%, 75%, 87.5%, 95%, 100%.
> **Decision:** focus on the first two, because they account for 75%.
> **Halving these two:** removes 75 defects. Removing all of the other three groups takes away only 50.
> **Think further:** if "wrong size" causes the most expensive returns, redraw the chart by **money** instead of by number of defects.

**Acceptance sampling** is still useful when testing destroys the product or the lot is very large. But it only shares the risk between buyer and seller and does not make the product better.`,nt=`> Question for this lesson: **the director says 5S is just a big clean-up. How can you prove it is worth the money?**

After this lesson you can run a 5S programme and a quality circle with figures from before and after *(CLO1, CLO4, CLO5)*.

## 1. The 5S programme

1. **Sort (Seiri):** remove things that are not needed.
2. **Set in order (Seiton):** a place for each thing, and anyone can find it.
3. **Shine (Seiso):** cleaning is also when you notice oil leaks and loose screws.
4. **Standardise (Seiketsu):** turn the first three into a standard with a sample picture and a person in charge.
5. **Sustain (Shitsuke):** keep it up as a habit.

**How to begin:** choose a small area, take photos first and measure the time spent looking for things. Attach a **red tag** to anything that may not be needed, and move it away if no one uses it for 30 days. Draw lines and attach labels. Score the area once a week. Do not throw away other people's things without asking.

> [!EXAMPLE] Example 1: Putting a price on 5S
> **A maintenance team of 12 people** each lose 15 minutes a day looking for tools, 250 working days a year.
> **Time lost:** 12 × 15 × 250 = 45,000 minutes = 750 hours.
> **In money** at 60 thousand dong an hour: 45 million dong a year.
> **After 5S,** each person loses only 4 minutes: 200 hours, or 12 million dong.
> **Saving:** 33 million dong a year. Shelves, labels and floor lines cost 10 million dong, paid back in about 4 months.
> **Condition:** the 550 hours gained must be used for something useful, such as preventive maintenance.

That answers the opening question: do not say "the workshop is cleaner", measure **search time, number of accidents and number of machine stops** before and after.

## 2. Quality circles

A **quality circle (QC circle)** is about 5 to 10 people from the same work area who volunteer to meet regularly and solve their own problems. The steps: choose a problem, collect data, find the cause, test a solution, measure the result, standardise, present.

> [!EXAMPLE] Example 2: A quality circle in a packing workshop
> **Problem:** 4% of 50,000 boxes a month are dented. Each damaged box costs 30 thousand dong.
> **Cost:** 2,000 boxes × 30 thousand = 60 million dong a month.
> **Finding the cause** with a cause-and-effect diagram: most boxes are dented when stacked more than 6 high.
> **Solution:** draw a limit line at 5 layers and add a pad in the middle.
> **After two months:** the rate is 1.5%, or 750 boxes, 22.5 million dong. The saving is 37.5 million dong a month.
> **Keeping the result:** put the 5-layer line into the work instruction and follow it with a p-chart.

Circles often fail when managers do not answer proposals, when people must take part outside working hours without pay, or when the results are used to find someone to blame.

## 3. Kaizen and lean

**Kaizen** is small, continuous improvement proposed by the people who do the work. **Lean production** finds and removes waste: overproduction, waiting, transport, overprocessing, inventory, unnecessary motion, defects and unused human talent.

**Asking why five times** takes you from the symptom to the root. The machine stopped because a fuse blew. The fuse blew because of an overload. The overload came from a dry bearing. The bearing was dry because the oil pump was weak. The pump was weak because grit got in, as there was no filter. Replace the fuse and it blows again tomorrow. Fit a filter and it stops happening.

**Error-proofing (Poka-yoke)** makes errors hard to commit: a plug fits only one way, a machine does not run while its door is open.

> [!TIP] Vietnam perspective
> Law No. **78/2025/QH15** amends the Law on Product and Goods Quality and took effect on **01/01/2026**. Goods are managed at three risk levels: low, medium and high. At the low level, businesses declare the applicable standard themselves. High-risk goods must be certified by a body designated by the state and must be traceable. Online sellers must publish information about quality and origin.
> Source: [Luat su Viet Nam, 2025 (in Vietnamese)](https://lsvn.vn/tu-01-01-2026-phan-biet-san-pham-hang-hoa-theo-03-muc-do-rui-ro-ve-kha-nang-quan-ly-a160818.html), [Nhan Dan newspaper, 2025 (in Vietnamese)](https://nhandan.vn/post-887856.html)

## 4. Responsibility when a defect is found

When a defective product may cause harm, the order of priority is: **stop sales, inform customers and the authorities, recall, find the root cause**, and only then discuss cost. Hiding a defect may protect revenue for a quarter, but it harms people and destroys trust for years. The person who reports a defect needs protection, not punishment.

> [!WARNING] Common exam mistakes
> **Confusing control limits with specification limits.** One comes from the process, the other from the customer.
> **Putting warranty cost under internal failure.** Once goods have reached the customer, it is external failure.
> **Saying a stable process certainly meets requirements.** A machine can be very stable at the wrong level.
> **Reciting 5S as slogans** without measurements from before and after.

## Practice and end-of-chapter check

1. The grand mean is 80, the average range 5, the sample size 4 (factor 0.729). What are the upper and lower limits?
2. Training costs 40, inspection 60, rework 90, warranty 110 (million dong). What share of the total is failure cost?
3. A process has 3 steps with a 95% yield each. What is the yield of the whole process?

*Answers: (1) 83.65 and 76.36. (2) 200 divided by 300 = 66.7%. (3) 0.95 to the power of 3 = 85.7%.*

---

### Open resources for further reading
- [ASQ, Seven Basic Quality Tools](https://asq.org/quality-resources/seven-basic-quality-tools) and [Cost of Quality](https://asq.org/quality-resources/cost-of-quality).
- [NIST, Variables Control Charts](https://www.itl.nist.gov/div898/handbook/pmc/section3/pmc32.htm).
- [LibreTexts, Managing Quality](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/05%3A_Managing_Quality).`,ot="Prevention, appraisal, internal failure and external failure.",at="How do control limits differ from specification limits?",st="Control limits are calculated from the data of the process. Specification limits are set by the customer or the design.",it="How does Cpk differ from Cp?",rt="Cpk also considers whether the mean is off centre. Cp looks only at the spread.",ht="prevention",dt="internal failure",ct="The grand mean is 200, the average range 10, the sample size 5 (factor 0.577). The upper limit of the mean chart is:",lt="257.7",ut="205.77",mt="200 + 0.577 × 10 = 205.77.",pt="50 million dong",ft="stop the machine at once",gt="A batch of toys already sold has small parts that come off easily and a child could swallow them. What must be done first?",yt="Stop sales, inform customers and recall",wt="Change the instructions on the website",bt="Plan, do, check and act.",vt="Which clauses contain the requirements of ISO 9001?",kt="How does a corrective action differ from a correction?",Tt="A corrective action removes the cause so that the error does not come back. A correction only deals with the error that has just happened.",xt="Defect rate 4.2%, 22 products over",At="Quality is fairly good, more effort needed",qt="P, because its impact is larger",Ct="Both equally",Et="Q, because 12 is greater than 10",St="How should a company treat its valid ISO 9001:2015 certificate at the start of 2027?",jt="Use it forever without any change",Pt="sign but write today's date",Lt="refuse to sign, record it as a nonconformity and plan a corrective action",Mt=`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content, calculations and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements

A group of 3 to 5 people writes an essay of 4,000 to 5,000 words: **improving operations and building a quality management system for one organisation** *(CLO1, CLO2, CLO3, CLO4, CLO5)*.

**Suggested structure:**

1. **Introduction:** the organisation, the problem, the group's short answer.
2. **Operations analysis:** process, demand forecast, capacity, and at least one of three parts: layout, inventory, scheduling.
3. **Quality analysis:** cost of quality, a Pareto chart, and a cause-and-effect diagram or control chart from the group's own data.
4. **Applying ISO 9001:** a process map, three measurable objectives, five risks with actions, a gap analysis against clauses 4 to 10. State whether you use the 2015 or the 2026 edition and why.
5. **Proposal:** a 6-month plan, costs, benefits, who is responsible.
6. **Conclusion:** the conditions for success, the limits of the work, the effects on workers and the environment.

Use at least 8 sources, including 3 academic books or articles and 1 legal document still in force. Cite in APA 7. Open every source to make sure it exists and says what you write.

**Required appendix:** the original spreadsheet and a table of who did what.

**How to submit:** paste the links to the document and the spreadsheet (viewing allowed), with a summary of 200 words.`,Ot="Sound structure",It="Explanation and analysis",zt="Proposals grow from evidence, options are compared and counter-arguments answered.",Wt="Specific recommendations with the conditions for use, the limits and the effects on people.",$t="Presentation of the text",Dt="A workshop has 5 people working 8 hours each and makes 320 products. Labour productivity is:",Ft="40 products per labour hour",Bt="320 divided by (5 × 8) = 320 divided by 40 = 8 products per labour hour.",Ht="The bottleneck of a process is drying. Buying another packing machine will:",Qt="Output is set by the slowest step. Improving another step only creates more idle time.",Rt="Because MAD does not show whether the forecast leans to one side",Nt="Fixed cost is 600 million dong, price 200 thousand dong, variable cost 120 thousand dong. The break-even point is:",Vt="3,000 products",Xt="5,000 products",_t="600,000 divided by (200 − 120) = 7,500 products.",Gt="9,000 machine hours are needed each year. Each machine has 2,400 hours with a 25% cushion. The number of machines to buy is:",Ut="Each machine provides 2,400 × 0.75 = 1,800 hours. 9,000 divided by 1,800 = 5 machines.",Yt="The ability to change your mind when new information arrives has value, especially when demand is uncertain.",Jt="Total task time is 420 seconds and the cycle time is 90 seconds. The minimum number of stations is:",Kt="External failure happens after the product has reached the customer.",Zt="2.50",en="7.50",tn="Check",an="Act",sn={"955q5mvzyt":`## 1. What will this course help you do?

After 9 chapters you can draw and measure a process, forecast demand, decide on capacity, location, layout and inventory, schedule work, and present a quality management system based on ISO 9001.

The course follows the syllabus **Production and Quality Management (077432)**, 3 credits, **150 hours**: 45 guided hours and 105 hours of self-study. You only need basic arithmetic, percentages and a spreadsheet.

**Books listed in the syllabus:**

- Dang Minh Trang, Luu Dan Tho (2016), *Modern Operations Management* (in Vietnamese).
- Pham Huy Tuan, Nguyen Phi Trung (2016), *Textbook of Production and Quality Management* (in Vietnamese).
- Dang Minh Trang, Luu Dan Tho (2015), *Modern Operations Management: Exercises and Solutions* (in Vietnamese).
- Tran Duc Loc, Tran Van Phung, Do Cong Nong (2013), *Textbook of Production and Operations Management* (in Vietnamese).

The syllabus teaches ISO 9001:2015. The **ISO 9001:2026** edition was published on 16/09/2026, so Chapter 9 teaches both. The Vietnamese figures in the course are up to date to December 2026.

## 2. How to study each chapter

1. **Read the opening question** and try to answer it for one minute before reading on.
2. **Watch the video**, read the lesson, then redo the examples in a spreadsheet. Do not just read the solutions.
3. **Flip the flashcards** once right after studying and once two days later.
4. **Take the quiz.** Below 70%, read the explanations, review the lesson and try again.

Chapters 2 and 3 need 25 hours each. Chapter 9 needs 10 hours. The other chapters need 15 hours each. The figures of the shops and workshops in the examples are **assumptions** that make the arithmetic easy, unless a source is given.

## 3. Assessment

| Component in the syllabus | Weight | On this system |
| :--- | :---: | :--- |
| Discussion | 30% | Group discussion assignment in Chapter 4 |
| Presentation | 20% | Group presentation in Chapter 7 |
| Essay | 50% | Group essay in Chapter 9 |

The quizzes in the course are for self-checking. The final mark **on this system** has three parts: assignments 50%, quizzes 30% and lesson completion 20%. If you take this subject at university, your official mark is decided by your lecturer with the weights 30, 20 and 50. University students must attend at least 80% of the classes. The certificate of the open course requires at least 80% of the lessons completed and a score of 4.0 out of 10 or higher.

## 4. Four rules for your work

- **Real data or clear assumptions.** Do not mix the two without a note.
- **Ask permission** before measuring or taking photos at someone else's workplace.
- **Do not include names or pictures** of staff or customers in your submission.
- **Safety first.** Do not propose cutting safety measures or rest time to raise productivity.`,w2mhstbm5p:e,"1ohjy0uc5wv":"The course [Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/) from MIT, licence CC BY-NC-SA 4.0. It was taught in 2004, so the examples are old, but the way of analysing still works well. Read it together with Chapters 1, 6 and 8.","1q458ihv06e":`> Question for this lesson: **two milk tea shops charge the same price and sell the same number of cups a day. Why does one earn twice the profit of the other?**

After this lesson you can draw the operating process of an organisation and calculate its productivity *(CLO1, CLO5)*.

## 1. The nature of operations

**Operations** turn inputs into outputs of higher value. A factory turns fabric into shirts. A hospital turns sick people into healthier people. A school turns people who do not know into people who can do.

Every operation has five parts:

1. **Inputs:** materials, labour, machines, capital, information.
2. **Transformation:** the steps that change shape, place, condition or understanding.
3. **Outputs:** goods or services.
4. **Feedback:** measurements and opinions used for adjustment.
5. **Environment:** laws, competitors, weather, things you cannot control.

**Operations management** is designing, running and improving that process.

## 2. How do goods and services differ?

| Criterion | Goods | Services |
| :--- | :--- | :--- |
| Form | Can be touched | Mostly intangible |
| Inventory | Can be stored and sold later | Cannot be stored, an empty seat is lost |
| Customer | Rarely present during production | Often takes part in the process |
| Measuring quality | Easy, by specifications | Hard, depends on perception |
| Location | Can be far from customers | Usually must be near customers |

Most businesses sell both. A restaurant sells food with service. A lift maker sells lifts with maintenance.

## 3. Drawing a process

To improve a process you must see it first. Follow six steps:

1. Choose a clear start point and end point.
2. Follow **one** product or **one** customer from start to finish.
3. Record every step, including **waiting** and **moving**.
4. Time each step at least five times.
5. Record who does it, which machine is used and what decision is made.
6. Ask at each step: would the customer be willing to pay for this?

A step where the answer is "yes" is a **value-adding** step. The other steps should be removed, combined or made faster, except those needed for safety and the law.

> [!EXAMPLE] Example 1: The bottleneck of a milk tea shop
> **Process:** take the order 20 seconds, make the tea 60 seconds, seal and hand over 15 seconds. Each step has one person, except tea making, which has 2.
> **Tea making:** 60 divided by 2 = 30 seconds per cup.
> **The bottleneck** is the slowest step, which is tea making: 3,600 divided by 30 = 120 cups an hour.
> **Add an order taker:** the shop still makes only 120 cups an hour.
> **Add a third tea maker:** tea making drops to 20 seconds, equal to order taking. The shop reaches 180 cups an hour.
> **Lesson:** improving a step that is not the bottleneck does not raise output.

## 4. The objectives of operations

- Low **cost**.
- **Quality** that matches the promise.
- **Speed** from order to delivery.
- **Dependability:** delivering on time.
- **Flexibility:** changing models and volumes quickly.

It is hard to be the best at all five at once. A low-cost airline puts cost first. An emergency room puts speed and quality first. Each organisation must choose which objective helps it win. The rest only need to reach a level customers accept.

## 5. Productivity

$$\\text{Productivity} = \\frac{\\text{Output}}{\\text{Input}}$$

Measured against one input, it is called **single-factor productivity**. Measured against the total cost of several inputs, it is called **multifactor productivity**.

> [!EXAMPLE] Example 2: Two milk tea shops (money in thousand dong per day)
> **Both shops** sell 240 cups at 25 each. Revenue per shop: 6,000.
> **Shop A:** 3 people × 8 hours = 24 labour hours. Labour productivity: 240 divided by 24 = 10 cups per labour hour.
> **Shop B:** 5 people × 8 hours = 40 labour hours. Labour productivity: 6 cups per labour hour.
> **Costs of shop A:** wages 24 × 30 = 720, materials 2,880, rent 600. Total 4,200, profit 1,800.
> **Costs of shop B:** wages 40 × 30 = 1,200, materials 3,312 because many cups are spoiled, rent 600. Total 5,112, profit 888.
> **Multifactor productivity:** shop A 6,000 divided by 4,200 = 1.43. Shop B 6,000 divided by 5,112 = 1.17.

That answers the opening question: the difference lies in **how the shop is run**, not in the selling price. Raising productivity does not mean forcing workers to go faster either. Shop B should first fix its recipe, the placing of its tools and its shift schedule.`,"91198qdjwy":`> Question for this lesson: **customers complain about long waits. Should you add staff, change the process or only change working hours?**

After this lesson you can list the decisions of an operations manager and measure waiting time before deciding *(CLO1, CLO4, CLO5)*.

## 1. Operations inside a business

Every business has three basic functions. **Marketing** creates demand. **Finance** provides capital and tracks money. **Operations** creates what is sold. Without any one of them, the business stops.

The three functions often conflict. Marketing wants many models, operations wants few so that production runs smoothly, finance wants little inventory. A good manager turns those wishes into numbers that can be compared, instead of arguing from feelings.

## 2. Ten main decisions

| Group | Decision | Studied in |
| :--- | :--- | :--- |
| Strategic | Product design, process and capacity | Chapter 3 |
| Strategic | Location | Chapter 4 |
| Strategic | Layout | Chapter 5 |
| Strategic | Quality and management system | Chapters 8, 9 |
| Tactical | Forecasting, aggregate planning | Chapter 2 |
| Tactical | Inventory, material requirements, supply chain | Chapter 6 |
| Daily | Scheduling, assignment, maintenance | Chapter 7 |

Strategic decisions are hard to reverse and last for years. Daily decisions are easy to fix but are repeated thousands of times. Both therefore deserve careful calculation.

**Aggregate planning** sets output for the next 3 to 18 months. There are two pure strategies. **Chase demand:** hire more or fewer people with the season, which keeps inventory low but costs more in staffing. **Level production:** produce evenly all year, which keeps jobs stable but costs more in inventory. Most businesses mix the two and add overtime or subcontracting.

**Maintenance** also has two directions. **Preventive maintenance** replaces parts on a schedule, before they fail. **Breakdown maintenance** is cheap at first but stops the machine without warning. A machine that is the bottleneck should get preventive maintenance.

## 3. Measuring waiting time with Little's law

In a system that runs steadily, three quantities are always linked:

$$L = \\lambda \\times W$$

$L$ is the average number of customers in the system, $\\lambda$ is the number of customers arriving per unit of time, $W$ is the average time a customer spends in the system. The formula holds for queues, unfinished orders and files waiting for approval.

> [!EXAMPLE] Example 1: How long do customers wait?
> **Count at peak time:** on average 18 customers are in the shop, and 120 customers are served each hour.
> **Time each customer spends in the shop:** 18 divided by 120 = 0.15 hours = 9 minutes.
> **The target is 5 minutes** with the same 120 customers an hour: the number in the shop must fall to 120 × 5 divided by 60 = 10.
> **How:** take orders by phone so that 8 customers do not have to stand and wait in the shop.
> **Meaning:** by counting people and output, you know the waiting time without timing each customer.

> [!EXAMPLE] Example 2: What share of the time adds value?
> **A loan file** takes 5 working days of 8 hours, which is 40 hours from submission to result.
> **Time when someone actually works on the file:** data entry 20 minutes, assessment 70 minutes, approval 30 minutes. Total 120 minutes = 2 hours.
> **Share of value-adding time:** 2 divided by 40 = 5%.
> **Work twice as fast:** saves 1 hour, the file still takes 39 hours.
> **Halve the waiting time between desks:** saves 19 hours, the file takes 21 hours.
> **Lesson:** attack waiting time first.

That also answers the opening question. **Measure first**: at which step do customers wait, and at what hour? If the jam is only at lunchtime, a new shift schedule may be enough. If one step is jammed all day, fix that step.

## 4. How has operations management changed?

- **18th and 19th centuries:** division of labour, interchangeable parts.
- **Early 20th century:** Taylor studied work motions, Ford ran the assembly line.
- **After 1950:** statistical quality control, the Toyota Production System.
- **From 1970:** computers calculated material requirements, followed by enterprise resource planning (ERP).
- **Today:** sensors, real-time data, artificial intelligence, the circular economy.

The tools change, the question does not: make what customers need, on time, with the least waste.

> [!TIP] Vietnam perspective
> Toyota Vietnam and the Ministry of Industry and Trade run a programme that supports domestic suppliers in the car industry. From 2020 to 2025 the programme supported **20 companies**. The round that closed on 14/01/2026 had 5 suppliers working on 5S, workplace safety and Kaizen, which reduced inventory and factory space. The article gives no figures for each company, so when you quote it, claim no more than that.
> Source: [Nhan Dan newspaper, January 2026 (in Vietnamese)](https://nhandan.vn/ocop/ho-tro-5-nha-cung-cap-tham-gia-du-an-giam-ton-kho-va-dien-tich-nha-xuong-post936966.html)

## 5. The responsibility of people who run operations

Operating decisions touch workers' health, customers' safety and the environment. Three principles for every lesson in this course:

1. **Safety and the law are conditions**, not goals to be traded for lower cost.
2. **Data must be honest.** A pretty report built on false data does more harm than an ugly report.
3. **State who loses** when you propose a change, and how that loss will be reduced.

> [!WARNING] Common exam mistakes
> **Confusing output with productivity.** If output rises because people were added, productivity may still fall.
> **Adding up step times to find capacity.** Capacity is set by the slowest step, not by the total time.
> **Using Little's law with mismatched units.** If customers are counted per hour, time also comes out in hours.
> **Believing services have no process.** Every service has a process that can be drawn.

## Practice and end-of-chapter check

1. A workshop has 4 people working 8 hours each and makes 160 products. What is the labour productivity?
2. A three-step process takes 40, 90 and 30 seconds, with one person at each step. What is the maximum output per hour?
3. A clinic has 30 people inside on average and finishes 20 people an hour. How long does each person stay?

*Answers: (1) 160 divided by 32 = 5 products per labour hour. (2) 3,600 divided by 90 = 40 products. (3) 30 divided by 20 = 1.5 hours.*

---

### Open resources for further reading
- [Operations Management (Abbas and Goosheh, Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), chapters 1 and 2.
- [Open University, Understanding operations management](https://www.open.edu/openlearn/money-business/leadership-management/understanding-operations-management/content-section-0).
- [MIT OpenCourseWare, Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/).`,"1xwehdz96u6":"What are operations?","191gyrjl8s4":"The process that turns inputs into goods or services of higher value.","5jsktk7p24":"What is a bottleneck?","1wonntlm6vq":"The slowest step of a process. It sets the maximum output of the whole process.",taw7vjpay2:t,"1ro1ow5youq":"Multifactor divides output by the total of several inputs in the same unit. Single-factor uses only one input, such as labour hours.",ia9mac4t1o:n,"17stli68am4":"Cost, quality, speed, dependability and flexibility.","1rx352w5aw4":"How is Little's law written?",hf0a5ksln1:o,"175s8xeslet":"What are the two pure strategies of aggregate planning?",okoo32efw4:a,"14pszhcm83o":"In the transformation model, customer opinions used to adjust the process belong to which part?",fa3gqjzayb:s,"1l8aiy023cq":"Feedback",wy9qfpf55j:i,"1uvd9qhc1p6":"Environment","294od5dqky9":"Feedback is the measurements and opinions that help adjust inputs and the process.",unftd3qeib:r,"1ics7td5c3n":"36 products","1822wrti4mo":"100 products","1zjlbkf7alm":"72 products","16vprvt12n9":"180 products",h1jmecosuy:h,rsm3lknvd7:d,"27ous8akxio":"Services cannot be put into storage","2cn5ok2f3y1":"Services are always cheaper than goods",jdzvr5xejs:c,hgyr9usp94:l,ruj7b4mn0h:u,"1uwr1vnyyi6":"Last month 10 people made 2,000 products. This month 12 people made 2,280 products with the same hours per person. Labour productivity:","186t9ukrxr7":"rose by 14%","235c7iah3s6":"did not change",p2x8tllo4i:m,"1rgzqffz97a":"fell by 5%",di89q9gtpm:p,"12ey4uuhum4":"The shop's bottleneck is tea making. Which action raises output?","1jewhgi6wh4":"Add a cashier",f41o4xk9au:f,xpb53utuu0:g,q9msurqja1:y,"287rylibija":"Output is set by the slowest step, so only improving tea making has an effect.","1f1mcci4qi6":'A foreman proposes dropping the safety check because it "adds no value for customers". The right response is to:',noxtvm36mo:w,"18cmm0wmejo":"drop this step on the night shift","1hmlwdfvff":"record it as done without doing it","1q376l69qei":"keep this step and find a faster way that still meets every requirement","1gdeh5sh7v":"Safety and the law are mandatory conditions. The method can be improved, but it must not be dropped or falsified.","24ju5ab9g60":`> Question for this lesson: **a food stall sells out its 80 rice meals every day. Is demand exactly 80 meals?**

After this lesson you can choose a suitable forecasting approach and calculate a moving average forecast *(CLO1, CLO2)*.

## 1. Demand and the role of forecasting

**Demand** is the quantity customers want to buy at a given price and time. **Sales** are the quantity actually sold. When stock runs out, sales are lower than demand.

There are two kinds of demand. **Independent demand** is decided by the market, such as the number of motorbikes sold, so it must be forecast. **Dependent demand** can be worked out from another plan, such as the number of wheels, so it only needs calculating. Chapter 6 covers the second kind.

Forecasts feed almost every decision: capacity, staffing, materials, cash. Forecasts are **always wrong to some degree**. The aim is to keep the error small, know its size in advance and prepare for it.

| Horizon | Time | Used for |
| :--- | :--- | :--- |
| Short term | Under 3 months | Ordering, shift planning, scheduling |
| Medium term | 3 months to 3 years | Production plans, budgets |
| Long term | Over 3 years | Building plants, choosing locations, new products |

A forecast for a **group of products** is usually more accurate than one for a single item. A forecast for **next week** is usually more accurate than one for next year.

> [!EXAMPLE] Example 1: The real demand of the rice stall
> **The stall opens from 8:00 to 20:00,** which is 12 hours. Every day the 80 meals are gone at 18:00, after 10 hours of selling.
> **Selling rate:** 80 divided by 10 = 8 meals an hour.
> **Estimated demand for the whole day** if customers arrive evenly: 8 × 12 = 96 meals.
> **Shortage of about** 16 meals a day.
> **Limit:** more people may come for dinner, so record how many ask after 18:00 to get a better estimate.

That answers the opening question. A forecast built on sales during stockouts will always be lower than real demand.

## 2. The seven-step forecasting process

1. Decide what decision the forecast is for.
2. Choose the item, the unit and the time horizon.
3. Collect and **clean the data:** stockout days, promotion days, entry errors.
4. **Draw a chart** to see the pattern of the data.
5. Choose one to three models that fit that pattern.
6. Test the models on past data, compare errors, then choose.
7. Use the forecast, track the error and adjust when needed.

Step 4 helps you separate four components of the series:

- **Trend:** a gradual rise or fall over many periods.
- **Seasonality:** repeats by week, month or quarter.
- **Cycle:** ups and downs over many years that follow the economy.
- **Random:** what remains and cannot be explained.

## 3. Two approaches

**Qualitative** methods rely on human judgement and suit new products or missing data:

- **Executive opinion:** fast, but easily led by the most senior person.
- **Sales force composite:** close to customers, but people may report low so that targets are easy to reach.
- **Customer survey:** direct, but buying intention is usually higher than real buying.
- **Delphi method:** ask experts anonymously over several rounds until opinions converge.

**Quantitative** methods use past data. **Time series** methods assume the future repeats past patterns. **Causal models** look for factors that explain demand, such as price or advertising.

The two should go together. Let a model give the first figure, then let people adjust it when they know something the model does not, for example that a competitor is about to open next door. Remember to record the reason for the adjustment.

## 4. Moving averages

A **naive forecast** takes the most recent period as it is. A **moving average** takes the average of the last $n$ periods. A **weighted moving average** gives newer periods larger weights.

$$F_{t+1} = \\frac{A_t + A_{t-1} + \\dots + A_{t-n+1}}{n}$$

$F$ is the forecast, $A$ is the actual value.

> [!EXAMPLE] Example 2: Forecasting the number of meals on day 7
> **The last six days:** 100, 110, 120, 115, 125, 130.
> **Naive forecast:** 130.
> **3-day moving average:** (115 + 125 + 130) divided by 3 = 123.3.
> **With weights 0.5, 0.3 and 0.2** from newest to oldest: 130 × 0.5 + 125 × 0.3 + 115 × 0.2 = 125.5.
> **Comment:** the data is rising, so a moving average always runs behind reality. A large weight on the newest period reduces this lag.

A large $n$ gives a smooth forecast that reacts slowly. A small $n$ is sensitive but easily pulled away by noise.`,"1mkcdnz56zo":`> Question for this lesson: **the shop sold 100 ice creams in November and only 60 in December. Is the shop getting weaker, or is it just the cold weather?**

After this lesson you can forecast series with a trend and series with seasonality *(CLO2)*.

## 1. Exponential smoothing

**Exponential smoothing** needs only the old forecast and the latest actual value:

$$F_{t+1} = F_t + \\alpha (A_t - F_t)$$

$\\alpha$ lies between 0 and 1. The formula says: the new forecast equals the old forecast plus a share of the error just made. A large $\\alpha$ reacts fast, a small $\\alpha$ stays stable.

> [!EXAMPLE] Example 1: Exponential smoothing with a constant of 0.3
> **Week 1:** forecast 100, actual 110. Forecast for week 2: 100 + 0.3 × 10 = 103.
> **Week 2:** actual 120. Forecast for week 3: 103 + 0.3 × 17 = 108.1.
> **Week 3:** actual 115. Forecast for week 4: 108.1 + 0.3 × 6.9 = 110.17, rounded to 110.
> **With a constant of 0.8:** the forecast for week 2 is 108, closer to reality but also more volatile.
> **How to choose the constant:** try several values on past data and take the one with the smallest error.

Simple exponential smoothing still **lags behind** when the data has a trend. In that case a trend component must be added.

## 2. Trend lines

We draw the straight line closest to the points, using the least squares method:

$$\\hat{y} = a + bx, \\quad b = \\frac{\\sum (x - \\bar{x})(y - \\bar{y})}{\\sum (x - \\bar{x})^2}, \\quad a = \\bar{y} - b\\bar{x}$$

> [!EXAMPLE] Example 2: A five-year trend (unit: thousand products)
> **Sales from year 1 to year 5:** 20, 24, 27, 33, 36.
> **Averages:** the year is 3, output is 28.
> **Numerator:** (−2)(−8) + (−1)(−4) + 0 + 1 × 5 + 2 × 8 = 41. **Denominator:** 4 + 1 + 0 + 1 + 4 = 10.
> **Slope:** b = 41 divided by 10 = 4.1. **Intercept:** a = 28 − 4.1 × 3 = 15.7.
> **Forecast for year 6:** 15.7 + 4.1 × 6 = 40.3 thousand products.
> **Careful:** the line does not know that the plant has a capacity limit or that the market is nearly saturated.

Spreadsheets have the functions \`SLOPE\`, \`INTERCEPT\` and \`FORECAST.LINEAR\`. Calculate by hand once to understand, then use the computer.

## 3. Data with seasonal variation

A **seasonal index** shows how far a period lies above or below the average. An index of 1.3 means 30% above. An index of 0.8 means 20% below. The four quarterly indices add up to 4, the twelve monthly indices add up to 12.

**Steps:**

1. Find the average of each quarter across the years.
2. Find the overall average of all quarters.
3. The seasonal index is the quarter's average divided by the overall average.
4. Forecast the whole year, divide it by four quarters, then multiply by the index.

> [!EXAMPLE] Example 3: Four quarters of a confectionery workshop (unit: tonnes)
> **Year 1:** 80, 100, 90, 130. Total 400. **Year 2:** 96, 118, 110, 156. Total 480.
> **Average of each quarter:** 88, 109, 100, 143. **Overall average:** 440 divided by 4 = 110.
> **Seasonal indices:** 0.80, 0.99, 0.91 and 1.30.
> **The forecast for year 3** is 560 tonnes, so the average quarter is 140 tonnes.
> **Forecast for quarter 1:** 140 × 0.80 = 112 tonnes. **Forecast for quarter 4:** 140 × 1.30 = 182 tonnes.
> **Meaning:** materials and people for quarter 4 must be more than 1.5 times those of quarter 1. Hiring and ordering must start in quarter 3.

**Deseasonalising** means dividing the actual value by the seasonal index to see the real trend. Suppose November has an index of 1.0 and December 0.5. The deseasonalised figures are 100 divided by 1.0 = 100 and 60 divided by 0.5 = 120. That answers the opening question: the shop is doing **20% better**, the cold season just hides it.

> [!TIP] Vietnam perspective
> Electricity load is a clear example of season and trend at the same time. At 13:50 on 24/06/2026, national peak load reached a record **58,456 MW**, up **13.5%** on the same period of 2025. The peak was caused by a heatwave. A forecast based on the yearly average would leave the power sector short exactly when power is needed most. So you must forecast the **peak**, not only the total.
> Source: [Tien Phong newspaper, June 2026 (in Vietnamese)](https://tienphong.vn/nang-nong-gay-gat-phu-tai-dien-quoc-gia-lap-ky-luc-moi-post1854153.tpo)

## 4. Tet is a special problem

Tet follows the lunar calendar, so it falls in January or February. If you compare January this year with January last year, you may be comparing a month with Tet to one without it. The solution: arrange the data by **weeks before Tet** instead of by month, then calculate seasonal indices.`,ekopbuca55:b,"2fy4pcvuazw":"Why can sales be lower than demand?",vo14q4e10b:v,d40v1stn6p:k,"2ge13sz7wcw":"Independent demand is decided by the market and must be forecast. Dependent demand can be calculated from the production plan.",wtx8w3tuh1:T,"907gfu30d5":"The new forecast equals the old forecast plus the constant times the error just made.","1zsb63wjfws":"What does a seasonal index of 1.3 mean?",r0t7ikorpi:x,"1tr7r1ezs1j":"What is MAD?","10fec5om67e":"The average of absolute forecast errors, in the same unit as the product.","5xboolkcpv":"What is the tracking signal for?","1nua9dco83r":"To detect a forecast leaning to one side. It is the sum of signed errors divided by MAD.","1b3n20x6pne":"The method that asks experts anonymously over several rounds until opinions converge is:",wuka5z70am:A,"22n6zd1zki":"Regression","26rmcqej6nm":"Moving average",abvondwe6d:q,qlm1o6a0ko:C,zy9qolkpn3:E,"23cjjd7rv3x":"500 + 0.25 × (460 − 500) = 500 − 10 = 490.","1ohkudxhtwx":"The forecast for the year is 2,400 products. The seasonal index of quarter 4 is 1.25. The forecast for quarter 4 is:","17lpy15p3st":"3,000","1pd4mdnhuin":"The average quarter is 2,400 divided by 4 = 600. Times 1.25 gives 750.","115mf3g2tds":"The tracking signal is 6 while the limit is 4. This shows that:","1c5kxptudyb":"the forecast is very accurate","1olml31kvwh":"demand does not change","10agcavig3t":"the forecast is persistently below actual values",b4s4udft3d:S,"11d5db3c26p":"A positive signed sum means actual values are usually above the forecast. The model needs fixing.","211ls5lhq10":"The director asks you to change the forecast from 900 to 1,200 so that it equals the target. You should:","1rksf3071c2":"change it without a note",v22fcv6lwb:j,"1xle56srdww":"refuse to give any forecast","1hsvwfdn88l":"take the average of the two, 1,050","13iwc4k3pj4":"A forecast is what the evidence supports, a target is what is desired. Mixing the two distorts material and staffing plans.","54knes9kl5":`> Question for this lesson: **an automatic machine makes each product three times cheaper. Why should many workshops still not buy it?**

After this lesson you can choose a process type that fits the volume and variety of your products *(CLO1, CLO3)*.

## 1. Types of production process

| Type | Volume | Variety | Example |
| :--- | :--- | :--- | :--- |
| Project | One | Very high | Building a bridge, making a film |
| Job shop | Low | High | Tailoring, machine shop |
| Batch | Medium | Medium | Confectionery, printed books |
| Assembly line | High | Low | Motorbikes, fridges |
| Continuous | Very high | Very low | Cement, electricity, milk |

Further down the table, machines become more **specialised**, fixed costs rise, the cost per product falls and changing models gets harder.

The approaches can be combined. **Mass customisation** uses standard parts that are assembled to each customer's wishes. A computer maker prepares the parts and assembles only when an order arrives.

## 2. Choosing a process with numbers

Compare the total cost of each option at volume $Q$:

$$TC = F + V \\times Q$$

$F$ is the fixed cost, $V$ is the variable cost per product.

> [!EXAMPLE] Example 1: General-purpose machine or automatic line? (unit: million dong a year)
> **General-purpose machine:** fixed cost 200, variable cost 0.06 per shirt.
> **Automatic line:** fixed cost 1,400, variable cost 0.02 per shirt.
> **Point where the two are equal:** (1,400 − 200) divided by (0.06 − 0.02) = 30,000 shirts a year.
> **A tailor making 10,000 shirts:** general-purpose 200 + 600 = 800, automatic line 1,400 + 200 = 1,600.
> **A factory making 50,000 shirts:** general-purpose 200 + 3,000 = 3,200, automatic line 1,400 + 1,000 = 2,400.
> **Conclusion:** below 30,000 shirts keep the general-purpose machine, above that buy the line.

That answers the opening question. A variable cost three times lower only pays when volume is large enough to spread the fixed cost. The tailor would also lose what customers pay for: **flexibility**.

## 3. Service processes

Services are hard because the customer is present and every customer has different needs. Two questions help classify them: does the service need **much labour** or much equipment, and is **customisation** high or low?

| | Low customisation | High customisation |
| :--- | :--- | :--- |
| Low labour | Airlines, budget hotels | Hospitals, car repair shops |
| High labour | Retail, mass education | Lawyers, consultants, private doctors |

**Seven strategies** for serving fast while keeping quality:

1. **Separate** work that needs the customer from work that does not. A bank keeps counters for customers and processes files behind them.
2. **Self-service:** customers pick goods and complete procedures themselves.
3. **Postponement:** customise only at the last step, such as mixing paint colours in the shop.
4. **Focus:** limit the menu to work fast.
5. **Modules:** build service packages from ready-made parts.
6. **Automate** repeated steps.
7. **Scheduling and training:** advance booking, and staff who can do several jobs.

> [!EXAMPLE] Example 2: Adding self check-in kiosks at an airport
> **Now:** 4 counters, 3 minutes per passenger. Capacity: 4 × 60 divided by 3 = 80 passengers an hour.
> **Assume** 60% of passengers use kiosks and 40% still go to a counter.
> **The counters serve 80 passengers,** so the total can rise to 80 divided by 0.40 = 200 passengers an hour.
> **Passengers using kiosks:** 200 × 0.60 = 120 an hour. Each takes 1 minute, so 120 divided by 60 = 2 kiosks are needed.
> **Result:** capacity rises from 80 to 200 without another counter.
> **What to keep:** one counter for older people and people with disabilities.

## 4. The service blueprint

A **service blueprint** draws the process in two parts separated by the **line of visibility**: above it is what customers see, below it is the work behind the scenes. At each step, mark where customers may wait, where errors may happen and how to block them. For example, a cash machine releases the money only after the customer takes the card, so customers rarely forget their card.`,"1bw9yh9tqcj":`> Question for this lesson: **a manager boasts that the machines are always 100% busy. Is that good news or a warning?**

After this lesson you can calculate the capacity needed for a demand forecast and find the break-even point *(CLO1, CLO3)*.

## 1. Three levels of capacity

- **Design capacity:** the maximum output under ideal conditions.
- **Effective capacity:** what can be done after maintenance, shift changes and model changes.
- **Actual output:** what is really made after breakdowns, material shortages and scrap.

$$\\text{Utilisation} = \\frac{\\text{Actual output}}{\\text{Design capacity}}, \\quad \\text{Efficiency} = \\frac{\\text{Actual output}}{\\text{Effective capacity}}$$

> [!EXAMPLE] Example 1: Measuring capacity and counting machines
> **A bakery** has a design capacity of 1,200 loaves a day, an effective capacity of 1,000 and an actual output of 850.
> **Utilisation:** 850 divided by 1,200 = 70.8%. **Efficiency:** 850 divided by 1,000 = 85%.
> **How many machines:** demand is 90,000 products a year, 10 machine minutes each, plus 500 hours for changeovers.
> **Machine hours needed:** 90,000 × 10 divided by 60 = 15,000. Adding 500 gives 15,500 hours.
> **Hours of one machine:** 2 shifts × 8 hours × 250 days = 4,000. Keeping a 20% cushion leaves 3,200 hours.
> **Number of machines:** 15,500 divided by 3,200 = 4.84, rounded **up** to 5 machines.

## 2. Why is a cushion needed?

Customers arrive unevenly and work takes uneven time. When utilisation nears 100%, queues grow very fast. With one service counter and random arrivals, the average number of customers in the system under the basic queueing model is:

| Utilisation | Average number of customers in the system |
| :---: | :---: |
| 50% | 1 |
| 80% | 4 |
| 90% | 9 |
| 95% | 19 |

From 80% to 95%, output rises by only 19%, yet the number of customers who must stay rises almost fivefold. That answers the opening question: 100% is usually a **warning**. A hospital needs a large cushion. A cement plant runs evenly and needs less.

The **capacity cushion** is 1 minus utilisation. The more demand varies and the more serious a shortage is, the larger the cushion should be.

## 3. When to expand?

- **Lead demand:** build in advance. Wins customers, but risks excess.
- **Lag demand:** wait for certainty, then build. Safe for capital, but loses customers.
- **Match demand:** add small steps. Flexible, but each step costs more.

Before building, try cheaper ways: fix the bottleneck, add a shift, subcontract, cut changeover time, encourage customers to buy off-peak.

**Calculating the date:** demand today is 10,000 and grows by 8% a year. After 5 years it is 10,000 × 1.08 to the power of 5, about 14,700. If current capacity is 12,000, you will be short from year three, when demand is 12,600. If building takes 18 months, the decision must be made within year one.

> [!TIP] Vietnam perspective
> VinFast opened its Ha Tinh plant on 29/06/2025 with a first-phase capacity of about **200,000 cars a year**, built in under 7 months. At the end of 2025, the Hai Phong plant delivered its **200,000th car of the year**. This is a strategy of adding capacity before all of the demand arrives. A question to discuss: if demand reaches only 60% of the forecast, how does the fixed cost per car change?
> Source: [Ha Tinh portal, June 2025 (in Vietnamese)](https://hatinh.gov.vn/vi/bai-viet/khanh-thanh-nha-may-san-xuat-o-to-dien-vinfast-ha-tinh), [VnEconomy, December 2025 (in Vietnamese)](https://vneconomy.vn/automotive/nha-may-vinfast-hai-phong-can-moc-xuat-xuong-chiec-o-to-dien-thu-200000-nam-2025.htm)

## 4. Break-even analysis

The **break-even point** is the volume at which revenue just equals total cost:

$$Q_{BE} = \\frac{F}{P - V}$$

$P$ is the selling price. The part $P - V$ is called the **contribution margin**: how much each product adds towards paying the fixed cost.

> [!EXAMPLE] Example 2: When does an industrial kitchen break even? (unit: thousand dong)
> **Fixed cost:** 900,000 a year. **Price per meal:** 50. **Variable cost:** 20.
> **Contribution margin:** 50 − 20 = 30 per meal.
> **Break-even:** 900,000 divided by 30 = 30,000 meals a year.
> **To earn a profit of 300,000:** (900,000 + 300,000) divided by 30 = 40,000 meals.
> **The kitchen can cook only 36,000 meals:** it can break even but cannot reach the desired profit. It must raise capacity, raise the price or cut the variable cost.
> **Cut the price to 45:** break-even rises to 900,000 divided by 25 = 36,000 meals. The kitchen must run at full capacity just to avoid a loss.

Break-even analysis assumes that price and variable cost stay the same and that everything made is sold. When you rent more space, the fixed cost jumps a step and you must calculate again.`,"873wi6ongd":`> Question for this lesson: **can building small and expanding later be worth more than building large at once, even if expansion costs more?**

After this lesson you can build a decision table, draw a decision tree and compare capacity investment options *(CLO3, CLO5)*.

## 1. The frame of a decision

Every decision has three parts: the **options** we can choose, the **states** we cannot control, and the **outcome** of each pair.

There are three situations. **Certainty:** the state is known, just take the best outcome. **Risk:** the probabilities are known. **Uncertainty:** even the probabilities are unknown.

## 2. When probabilities are unknown

- **Optimistic (maximax):** choose the option whose best outcome is highest.
- **Cautious (maximin):** choose the option whose worst outcome is least bad.
- **Equally likely (Laplace):** treat all states alike and take the average.
- **Least regret (minimax regret):** choose the option whose largest regret is smallest.

> [!EXAMPLE] Example 1: Three capacity options (profit, unit: billion dong)
> **Build large:** good market 20, bad market −18. **Build small:** good 10, bad −2. **Do not build:** 0 and 0.
> **Optimistic:** build large, because 20 is the highest. **Cautious:** do not build, because 0 beats −2 and −18.
> **Equally likely:** large (20 − 18) divided by 2 = 1, small (10 − 2) divided by 2 = 4. Choose small.
> **Largest regret:** large 18, small 10, do not build 20. Choose small.
> **Comment:** from one table, four criteria give three different answers. A criterion reflects an attitude to risk, so choose it before looking at the results.

## 3. When probabilities are known

**Expected monetary value (EMV)** is the average of the outcomes weighted by probability.

Suppose the probability of a good market is 0.6. Build large: 0.6 × 20 + 0.4 × (−18) = 4.8. Build small: 0.6 × 10 + 0.4 × (−2) = 5.2. Do not build: 0. Choose small.

The **expected value of perfect information (EVPI)** is the most you should pay to know the future. If we knew, we would build large in a good market and not build in a bad one: 0.6 × 20 + 0.4 × 0 = 12. Subtract 5.2 and **6.8 billion dong** remains. No survey is perfect, so it must cost far less than this.

## 4. Decision trees

When several decisions follow one another, draw a tree. A **square** is a point where we decide. A **circle** is a point where the market decides. Draw from left to right, calculate from **right to left**: at a circle take the expected value, at a square take the best branch.

> [!EXAMPLE] Example 2: Build small, then expand (unit: billion dong)
> **Branch 1, build large at once:** the EMV is 4.8 as above.
> **Branch 2, build small.** After two years, if the market is good, we may expand (total profit 14) or stay as we are (profit 10).
> **Calculate from right to left:** at the square choose to expand, because 14 is greater than 10.
> **If the market is bad:** stay as we are, outcome −2.
> **EMV of branch 2:** 0.6 × 14 + 0.4 × (−2) = 7.6.
> **Value of the right to wait:** 7.6 − 5.2 = 2.4.
> **Conclusion:** build small and keep land for expansion, even though 14 is still below the 20 of building large.

That answers the opening question. The ability to **change your mind after learning more** has real value. To have that right you must prepare from the start: buy enough land, lay the foundations, sign contracts with an expansion clause.

EMV is the average of many repetitions. A business builds only once, and a loss of 18 billion could bankrupt it. So always ask one more thing: can we survive the worst outcome?

## 5. Investment strategy

Capacity investment produces cash flows over many years, so they must be brought back to today. **Net present value (NPV)** is the sum of discounted cash flows minus the capital invested. If NPV is positive, the project is worth doing.

$$NPV = \\sum_{t=1}^{n} \\frac{CF_t}{(1+i)^t} - C_0$$

> [!EXAMPLE] Example 3: Should we buy a new machine? (unit: billion dong)
> **Capital:** 10. **Savings each year:** 4 for 3 years. **Sale of the machine at the end of year 3:** 1.
> **Discount rate 12%:** 4 × 2.402 + 1 × 0.712 = 9.61 + 0.71 = 10.32. NPV = 0.32, so buy.
> **Discount rate 15%:** 4 × 2.283 + 1 × 0.658 = 9.13 + 0.66 = 9.79. NPV = −0.21, do not buy.
> **Lesson:** the decision changes with the interest rate. Also report the rate at which NPV is 0, here about 14%.

**Three common choices** are buying, leasing and subcontracting. Buying is cheap in the long run if the machine is used a lot. Leasing keeps cash and makes it easy to change technology. Subcontracting moves the capacity risk to someone else but gives up some control over quality.

> [!WARNING] Common exam mistakes
> **Rounding the number of machines down.** 4.1 machines still means buying 5, or explaining how the gap will be covered.
> **Confusing efficiency with utilisation.** Efficiency divides by effective capacity, so it is always at least as high as utilisation.
> **Calculating a decision tree from left to right.** You must work back from the final outcomes.
> **Thinking EMV is the money you will receive.** It is an average, and sometimes no outcome equals it.

## Practice and end-of-chapter check

1. Design capacity is 500, effective capacity 400, actual output 360. Find utilisation and efficiency.
2. Fixed cost is 240 million dong, price 80 thousand dong, variable cost 50 thousand dong. What is the break-even point?
3. An option earns 30 with probability 0.7 and loses 20 with probability 0.3. What is the EMV?

*Answers: (1) 72% and 90%. (2) 240,000 divided by 30 = 8,000 products. (3) 21 − 6 = 15.*

---

### Open resources for further reading
- [LibreTexts, Strategic Capacity Planning](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/07%3A_Strategic_Capacity_Planning).
- [Operations Management (Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), chapters 5 and 8.`,welrctpfjd:P,"1854mcia9fn":"Project, job shop, batch, assembly line and continuous.",lm31n8jco0:L,"70atcysltz":"Utilisation divides output by design capacity. Efficiency divides by effective capacity.",fx6e30a3ak:M,"22n36xl22eh":"Fixed cost divided by the difference between price and variable cost per product.",p0on7l8sjd:O,"1tek71u3lfe":"Expected monetary value, the average of outcomes weighted by probability.",teoc2rnphe:I,z0myxn8ifq:z,"1208t06zgwo":"Why not run at 100% capacity?","2edepyur9ev":"Because demand and working time vary. Near 100%, queues grow very fast.","1d6y60u9qmj":"The process type with very high volume and very low variety is:",lx7qi357l4:W,"198n6rbbxlt":"Job shop",mv5saymm6c:$,qd2yuouvh1:D,bblaydcz1z:F,"1k0yuydflbn":"Design capacity is 800, effective capacity 640, actual output 576. Efficiency is:","10acf9otett":"576 divided by 640 = 90%. Utilisation is 576 divided by 800 = 72%.",u739l6vb52:B,"1xfnek186o1":"3,200 products",b5zn10xs1u:H,"12i1kkjms3i":"8,000 products",t76g4qzvnu:Q,twnrvt3be2:R,"2ayhs6fugf5":"An option earns 50 with probability 0.4 and loses 10 with probability 0.6. The EMV is:","7jpunglqx6":"0.4 × 50 − 0.6 × 10 = 20 − 6 = 14.","1b9vq2kv8ob":"The maximin rule suits what kind of decision maker?","2jrer7kc6n":"Optimistic and fond of risk",i3lyc89gph:N,"27x8c9vlozv":"Interested only in the highest profit","2nu6qs6rj":"Cautious and keen to avoid the worst outcome",lqhha0xs5i:V,s2nd9bnozs:X,"13rd0lk7pak":"no queue","1ycmdmj1w27":"a long queue that changes unpredictably","10ozeovgkot":"staff idle most of the time","1hqq5xfbkxn":"zero service time per customer","1uw451d8po5":"When utilisation nears 100%, even a small variation creates a long queue.","22jpuxzowj1":`> Question for this lesson: **an industrial park in another province rents land for 6% less. How many reasons could still make moving the factory a loss?**

After this lesson you can compare factory locations by score and by cost *(CLO1, CLO5)*.

## 1. The nature and role of location

Choosing a location means choosing where to put a factory, warehouse or shop. This decision has three features:

- **Hard to reverse.** Moving a factory costs money for dismantling and loses skilled people and customers.
- **It locks in costs for many years.** Transport, wages and rent follow the location.
- **It also affects revenue** if customers must come to the place.

The goals differ too. A **factory** usually looks for the lowest total cost. A **shop** looks for the highest revenue relative to cost. A **fire station or hospital** looks for a place from which everyone can be reached within the allowed time.

When space runs out, a business has four choices: expand on site, add a new site, move completely, or stay and subcontract. Do not skip the last one.

## 2. Factors that affect location

| Level | Questions to answer |
| :--- | :--- |
| Country | Law, tax, exchange rate, stability, trade agreements? |
| Region, province | Labour, transport, power and water, close to materials or close to the market? |
| Site | Price, area, soil, flooding, waste treatment, access road? |

**Stay close to materials** when they are heavy, perishable or lose much weight in processing, such as sugar cane, fish and limestone. **Stay close to the market** when the product is bulky or must be fresh, such as soft drinks, bread and ready-mixed concrete.

**Low wages are not always cheap.** Calculate the labour cost **per product**. A place that pays 400 thousand dong a day, with 80 products per person, costs 5 thousand dong per product. A place that pays 330 thousand dong a day but gets only 60 products costs 5.5 thousand dong.

## 3. The factor rating method

Steps: list the factors, give weights that add up to 1, score each place from 0 to 100, multiply and add, then **try changing the weights**.

> [!EXAMPLE] Example 1: Two locations for a garment workshop
> **Weights:** labour 0.30, transport 0.25, rent 0.20, utilities 0.15, living environment 0.10.
> **Place A scores in order:** 70, 90, 55, 90, 85. **Place B:** 85, 70, 80, 60, 70.
> **Score of A:** 21 + 22.5 + 11 + 13.5 + 8.5 = 76.5.
> **Score of B:** 25.5 + 17.5 + 16 + 9 + 7 = 75.0. Choose A, but only by 1.5 points.
> **Change the weights:** labour rises to 0.40, transport falls to 0.15. A drops to 74.5, B rises to 76.5.
> **Conclusion:** the result is reversed. The two places are nearly equal, so visit them and calculate costs before choosing.

This method is partly subjective. Set the weights **before** scoring, so that no one adjusts them to suit a favourite place.

## 4. Cost-volume analysis

This works like choosing a process in Lesson 3.1: each place has its own fixed and variable cost. The cheapest place depends on volume.

> [!EXAMPLE] Example 2: Three provinces, three cost structures (unit: billion dong, volume Q in thousand products)
> **Place X:** 3 + 0.075 × Q. **Place Y:** 6 + 0.045 × Q. **Place Z:** 11 + 0.025 × Q.
> **X and Y are equal** when Q = 3 divided by 0.03 = 100. **Y and Z are equal** when Q = 5 divided by 0.02 = 250.
> **Reading the result:** below 100 thousand products choose X, from 100 to 250 thousand choose Y, above 250 thousand choose Z.
> **A plan of 200 thousand products:** X costs 18, Y costs 15, Z costs 16. Choose Y.
> **If the forecast rises to 300 thousand after three years:** Y costs 19.5, Z costs 18.5. Z must be considered from the start.

> [!TIP] Vietnam perspective
> According to Cushman & Wakefield, industrial land rent in quarter 3 of 2026 was **4.99 million dong per m² for the whole lease term** in Ho Chi Minh City and **4.68 million dong** in Tay Ninh, about 6% lower. Occupancy was 85.1% in Ho Chi Minh City and 60.9% in Tay Ninh. A place with more vacant land is usually easier to negotiate with and has room for expansion. These figures follow the provincial boundaries after the mergers, so do not compare them directly with older reports.
> Source: [Cushman & Wakefield, November 2026 (in Vietnamese)](https://www.cushmanwakefield.com/vi-vn/vietnam/news/2026/11/industrial-property-values-in-southern-vietnam)

Now answer the opening question. For a site of 20,000 m², a gap of 0.31 million dong per m² is 6.2 billion dong for the whole lease term, which may last for decades. If transport costs 0.5 billion dong more each year, the saving is gone in less than 13 years. That does not yet include hiring new people, training and interrupted production. Land price is only **one line** in the spreadsheet.`,"174nz54ub2k":`> Question for this lesson: **you deliver goods to four cities. Is a warehouse exactly in the middle of the four points the best choice?**

After this lesson you can locate a warehouse by the volume of goods and assess a shop location *(CLO1, CLO5)*.

## 1. The centre of gravity method

This method finds a warehouse point that keeps the distance goods travel short, taking **volume** into account:

$$X = \\frac{\\sum x_i W_i}{\\sum W_i}, \\quad Y = \\frac{\\sum y_i W_i}{\\sum W_i}$$

$x_i, y_i$ are the coordinates of delivery point $i$, and $W_i$ is the quantity delivered there.

> [!EXAMPLE] Example 1: A warehouse for four shops
> **Coordinates and quantities (boxes per month):** A (30, 120) receives 2,000, B (90, 110) receives 1,000, C (130, 130) receives 1,000, D (60, 40) receives 2,000.
> **Total quantity:** 6,000 boxes.
> **X:** (60,000 + 90,000 + 130,000 + 120,000) divided by 6,000 = 66.7.
> **Y:** (240,000 + 110,000 + 130,000 + 80,000) divided by 6,000 = 93.3.
> **The simple midpoint** of the four shops is (77.5, 100).
> **Comment:** the warehouse moves towards A and D, because those two receive twice as much.

That answers the opening question: the warehouse belongs at the **centre of gravity of the goods**, not in the middle of the map. The result is only a starting point. The calculated point may fall in a river, a residential area or a zone closed to trucks. Look for a real site nearby, then recalculate with real road distances.

## 2. The transportation problem

When there are already several plants and several destinations, a new plant changes **the whole network**. So the total cost of the network must be compared.

> [!EXAMPLE] Example 2: Where should the second plant be? (transport cost, thousand dong per crate)
> **Demand:** Hanoi 300, Da Nang 300, Ho Chi Minh City 400 crates. Each plant can make 500 crates.
> **Existing plant in Ho Chi Minh City:** to Hanoi 30, Da Nang 20, Ho Chi Minh City 5.
> **Da Nang option:** to Hanoi 18, Da Nang 4, Ho Chi Minh City 20.
> **Best allocation:** Da Nang ships 300 locally and 200 to Hanoi. Ho Chi Minh City ships 400 locally and 100 to Hanoi. Total: 1,200 + 3,600 + 2,000 + 3,000 = 9,800.
> **Hanoi option:** to Hanoi 4, Da Nang 18, Ho Chi Minh City 30.
> **Best allocation:** Hanoi ships 300 locally and 200 to Da Nang. Ho Chi Minh City ships 400 locally and 100 to Da Nang. Total: 1,200 + 3,600 + 2,000 + 2,000 = 8,800.
> **Conclusion:** choose Hanoi, cheaper by 1,000 thousand dong per delivery round, even though Da Nang lies in the middle.

For a large network, use the Solver tool of a spreadsheet: the unknown cells are the crates on each route, the goal is the lowest total cost, and the constraints are capacity and demand.

## 3. Locating a service business

Shops, clinics and cinemas live on **the flow of customers**. The question changes from "where is it cheapest" to "where are the most suitable customers".

| | Factory | Service |
| :--- | :--- | :--- |
| Focus | Cost | Revenue |
| Main data | Transport, wages, utilities | Population, income, number of passers-by |
| Techniques | Centre of gravity, transportation, cost-volume | Customer counts, gravity model, digital maps |
| Assumption | Customers do not care where goods are made | Customers must come or be served on the spot |

The **gravity model** says that customers are drawn to large shops and dislike long distances. Attraction equals floor area divided by the square of the distance. The probability that a customer chooses a shop equals its attraction divided by the total attraction.

> [!EXAMPLE] Example 3: The small supermarket nearby or the large one further away?
> **Supermarket A:** 400 m², 2 km from the neighbourhood. Attraction: 400 divided by 4 = 100.
> **Supermarket B:** 1,800 m², 6 km away. Attraction: 1,800 divided by 36 = 50.
> **Probability of choosing A:** 100 divided by 150 = 66.7%. **Choosing B:** 33.3%.
> **A neighbourhood of 3,000 households:** about 2,000 households go to A.
> **Limit:** the model ignores prices, parking, home delivery and habit. Survey a few dozen people to check.

**Emergency service networks** use another criterion: count how many people can be reached within 10 minutes. One more station in a remote area may be poor value in money terms, yet it saves lives.

## 4. Checks before signing the contract

1. Visit the site at **three different times at least**: morning, evening and a rainy day.
2. Check zoning, land papers, fire safety and environmental rules.
3. Ask three businesses already there about power, water and hiring.
4. Meet the neighbours if the site produces noise, smell or truck traffic.
5. Work out an **exit plan**: if the choice is wrong, how much is lost?

Choosing a place because its environmental rules are weak moves the cost onto the people who live there. It is unethical and also risky, because rules may tighten while the factory still has decades to run.

> [!WARNING] Common exam mistakes
> **Weights that do not add up to 1.** The total scores then cannot be compared.
> **Averaging the coordinates and forgetting to multiply by the quantity.**
> **Comparing only the cost of the new plant** in the transportation problem. Compare the total cost of the whole network.
> **Using factory criteria for a shop.** The cheapest place usually has the fewest customers.

## Practice and end-of-chapter check

1. Place M scores 80 and 60 with weights 0.7 and 0.3. What is the total score?
2. Two delivery points have x coordinates 10 and 50 and quantities 300 and 100. What is the x coordinate of the warehouse?
3. Place P costs 4 + 0.06 × Q and place R costs 7 + 0.04 × Q (billion dong, thousand products). At what volume are they equal?

*Answers: (1) 56 + 18 = 74. (2) (3,000 + 5,000) divided by 400 = 20. (3) 3 divided by 0.02 = 150 thousand products.*

---

### Open resources for further reading
- [Operations Management, section 9.3: location methods](https://ecampusontario.pressbooks.pub/opsmgmt/?p=137).
- [LibreTexts, Facility Location](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/08%3A_Facility_Location).`,"4qw2isdr9e":"Why does the location decision matter?","1e1uyrhqmi4":"Because it is hard to reverse and locks in costs and revenue for many years.","2b4gobnp05y":"When should a factory be close to its materials?","1e9ovyaz5tq":"When materials are heavy, perishable or lose much weight in processing.","1cf28w1u9a5":"How does factor rating work?","1uh7x34uvjp":"Give weights that add up to 1, score each place, multiply and add, then try changing the weights.",phxnkcfby1:_,qq6c3j683g:G,"122q0ofllwv":"What does the transportation problem compare?","2ayfeomahrx":"The total transport cost of the whole network for each location option.",vprophkpxi:U,"1whq9e773am":"Floor area divided by the square of the distance to the customer.",m5n39yh3ph:Y,"17rvjbgksk3":"the city centre","265u95dwzba":"the area where the cane grows","178qkanriqc":"an airport","1d62cw65a3i":"a university","213dryu210a":"Cane is heavy, loses quality quickly and most of its weight is removed in processing, so long transport is costly.","1err1lvuqx6":"A place pays 360 thousand dong a day and each person makes 90 products. The labour cost per product is:","14pajmcznwk":"3.6 thousand dong","1ypvvsczcto":"9 thousand dong","1toramru8hh":"2.5 thousand dong","2d6ytfsywhn":"4 thousand dong",zn0vaeraze:J,"7q5bqlts0a":"Two shops have x coordinates 20 and 80 and receive 100 and 200 boxes. The x coordinate of the warehouse by the centre of gravity method is:","1fsuw2tucoz":"(20 × 100 + 80 × 200) divided by 300 = 18,000 divided by 300 = 60.",rjeb3eclur:K,"29y7v0fu6":"The attraction of M is 900 divided by 9 = 100, that of N is 400 divided by 4 = 100. The two are equal.","1wx7rwe9ijr":"Two locations have total scores of 76.5 and 75.0. The next thing to do is:","20gj0yvcznq":"Choose the place with 76.5 at once","1ph6k00wdlc":"Choose the place with 75.0 at once","1y5p91rc9tw":"Drop both places",yxynd5y7j5:Z,dwvrlrxhsr:ee,"73zg45g2xa":"A province has low rent but no suitable wastewater plant yet. The responsible approach is to:","1vi233fs1eu":"rent at once and discharge at night","1ij5klnsmtj":"add the cost of treating wastewater to standard to the option, then compare","1eysuythbew":"remove the environment section from the report","12bqramniio":"wait for a complaint before acting",h7muzpic9f:te,"5y9hfirt03":`> **AI use level: AI-1 (AI-assisted).** You may use AI for suggestions, style editing and finding errors. The content, calculations and reasoning must be your own. At the end of your submission, state which tool you used, what you used it for, and what you verified and changed.

## Requirements

A group of 3 to 5 people chooses **one real place** nearby: a food stall, a canteen, a laundry, a clinic, a shop or a small workshop. Observe, measure and discuss to answer: **should the process, the capacity or the location change first?** *(CLO1, CLO2, CLO3, CLO5)*.

**The discussion record has five parts:**

1. **Current process:** a diagram of the steps, the time of each step measured at least 5 times, the bottleneck.
2. **Forecast:** demand for at least 6 periods, one forecasting method and its MAD.
3. **Capacity:** current utilisation and the number of people or machines needed for the forecast.
4. **Location:** score the current place and one other place, and try changing the weights.
5. **Each member's opinion:** everyone gives one proposal and one counter-argument, and the group explains its decision.

**Before submitting, check for yourselves:** has the owner given permission, which figures are measured and which are assumed, does the work contain other people's names or pictures?

**How to submit:** paste the links to the record and the spreadsheet (viewing allowed), with a summary of 200 words.`,"1e077exl87n":"Attendance and diligence",c1f6wcvtxq:ne,"28y743q2f97":"Attitude","2ddizxm294c":"Takes on work actively, listens and respects other opinions.","1d0hcxhkx4y":"Discussion skills","1ox2btghk22":"Gives opinions backed by data, challenges to the point and helps the group reach a reasoned decision.","2ag95i9x45b":"Quality of contributions","2cqlded4qhq":"The diagram, forecast, capacity and scoring table are calculated correctly, and the proposal is feasible.","1u1c96na0wt":`> Question for this lesson: **assembling one car takes many labour hours. How can a plant still turn out a car every 80-odd seconds?**

After this lesson you can choose a layout type and balance a simple production line *(CLO1, CLO5)*.

## 1. Material handling

Moving materials costs money, takes time and damages goods, but it does **not** make the product better. So the goal of every layout is to move less and more safely.

**Principles:**

- Short, one-way routes that do not cross.
- Move sensible quantities and avoid empty trips.
- Use gravity and conveyors when the flow is fixed.
- Separate walkways from forklift lanes.
- Keep heavy items between knee and shoulder height.

| Equipment | Suits |
| :--- | :--- |
| Conveyor | Fixed route, large quantity |
| Forklift, trolley | Changing route, medium quantity |
| Overhead crane | Very heavy items within one area |
| Automated guided vehicle (AGV) | Repeated routes that must be changeable |

## 2. Types of layout

- **Product layout:** machines follow the order of the steps, as on a car assembly line. Fast and cheap per product, but hard to change models, and one failure stops the whole line.
- **Process layout:** machines of the same kind stand together, as a hospital has an imaging department and a laboratory. Flexible, but with much walking and waiting.
- **Fixed-position layout:** the product stays still while people and machines come to it, as in shipbuilding and house building.
- **Cellular layout:** a group of different machines serves one family of similar products, often in a U shape so that one person can watch several machines.
- **Combined layout:** many factories use both, for example machining by process and assembly by product.
- **Retail, warehouse and office** layouts have their own rules, covered in Lesson 5.2.

## 3. Analysing a product layout

On a line, tasks are divided among **stations**. The goal is to keep all stations about equally busy. Steps:

1. List the tasks, their times and **which must come first**.
2. Find the **cycle time:** working time per day divided by demand per day.
3. Find the **minimum number of stations:** total task time divided by cycle time, rounded up.
4. Assign tasks to stations. Give priority to the longest task among those that are allowed and still fit.
5. Calculate efficiency and improve.

$$\\text{Line efficiency} = \\frac{\\text{Total task time}}{\\text{Number of stations} \\times \\text{Cycle time}}$$

> [!EXAMPLE] Example 1: An electric fan assembly line
> **A shift of 8 hours** = 28,800 seconds, 480 fans needed. Cycle time: 60 seconds.
> **Tasks (seconds):** A 40, B 30 (after A), C 20 (after A), D 35 (after B), E 25 (after C), F 30 (after D and E). Total 180.
> **Minimum number of stations:** 180 divided by 60 = 3.
> **Assignment:** station 1 has A and C (60), station 2 has B and E (55), station 3 is D (35), station 4 is F (30).
> **Result:** 4 stations. Efficiency: 180 divided by (4 × 60) = 75%.
> **Why 3 stations are not reached:** D and F together take 65 seconds, 5 seconds too many.

> [!EXAMPLE] Example 2: A 5-second improvement saves a station
> **The engineering team** builds a jig that cuts task D from 35 to 30 seconds.
> **New assignment:** station 1 has A and C (60), station 2 has B and D (60), station 3 has E and F (55).
> **New efficiency:** 175 divided by (3 × 60) = 97.2%.
> **The fourth person** moves to inspection and break cover, and is not dismissed.
> **Caution:** a station running at exactly 60 seconds has no cushion. Keep a relief worker and a button that stops the line when a fault appears.

This answers the opening question. Many cars are built **at the same time** at many stations. The pace of output equals the time of the slowest station, not the total time to build one car.

> [!TIP] Vietnam perspective
> On 14/12/2025 the VinFast Hai Phong plant set a record of **1,062 cars in one day**, close to 43 cars an hour according to the article. Dividing 3,600 seconds by 43 gives a pace of about **84 seconds per car**. That is the pace of the whole plant, which may contain several lines, so it does not mean each car takes only 84 seconds to assemble.
> Source: [VnEconomy, December 2025 (in Vietnamese)](https://vneconomy.vn/automotive/nha-may-vinfast-hai-phong-can-moc-xuat-xuong-chiec-o-to-dien-thu-200000-nam-2025.htm)

## 4. People on the line

Repeating one motion thousands of times easily causes muscle and joint pain and boredom. Ways to reduce it: rotate positions by the hour, train people in several skills, set benches at the right height and give people the right to stop the line when they see a fault. A line that is balanced on paper but injures people is still a broken line.`,"8ldstvgxnn":`> Question for this lesson: **in a warehouse, fast-moving goods are placed near the door. Why does a supermarket often keep items many people buy deep inside?**

After this lesson you can arrange departments to reduce distance and explain how warehouses and shops are laid out *(CLO1, CLO5)*.

## 1. Layout for intermittent processes

Job shops, hospitals and schools have many kinds of work, and each kind follows a different route. Machines cannot be placed in one common order. The approach is to place departments that **exchange the most** close to each other.

$$\\text{Total distance} = \\sum_{i,j} F_{ij} \\times D_{ij}$$

$F_{ij}$ is the number of trips between two departments, $D_{ij}$ is the distance between them. If the cost per metre differs, multiply by the cost as well.

**Steps:**

1. Make a table of trips between each pair of departments in a normal week.
2. Draw the possible positions and distances.
3. Try a placement and calculate the total distance.
4. Swap pairs and keep any change that lowers the total.
5. Check the constraints: noise, hygiene, emergency exits, load-bearing walls.

> [!EXAMPLE] Example 1: Four rooms in a clinic
> **Four rooms in a row,** with neighbouring rooms 10 m apart.
> **Trips per day:** A–B 30, A–C 80, A–D 20, B–C 10, B–D 60, C–D 40.
> **Current order A, B, C, D:** 300 + 1,600 + 600 + 100 + 1,200 + 400 = 4,200 m.
> **Order B, D, C, A:** the busiest pairs, A–C and B–D, are both neighbours.
> **New total:** 900 + 800 + 400 + 200 + 600 + 400 = 3,300 m, down 21.4%.
> **Over a year of 300 days:** staff and patients walk 270 km less.

With 4 rooms there are 24 arrangements, so all can be tried. With 10 rooms there are more than 3.6 million, so software or an approximate search is needed.

A **relationship chart** is used when trips are hard to count. Each pair is rated from "must be close" to "must not be close". For example, the emergency room must be close to imaging, and a kitchen must not be close to a chemical store.

## 2. Production cells

If a group of products in the workshop follows the same route, move them into one **cell**. The benefits are less movement, less work in process and faults that are easy to see. The condition is that the group is large and stable enough. A part that used to travel 200 m through four areas and wait at each can be finished in a cell a few metres wide.

## 3. Warehouses

In a warehouse, most of a picker's time is spent **walking**. The basic rule: goods picked most often are placed closest to the door. Count the **number of picks**, not the quantity or the value.

> [!EXAMPLE] Example 2: Swapping three groups of goods
> **Picks per day:** group 1 has 500, group 2 has 100, group 3 has 50.
> **Three zones lie** 10 m, 30 m and 50 m from the door.
> **Wrong placement** (group 1 furthest away): 500 × 50 + 100 × 30 + 50 × 10 = 28,500 m a day.
> **Right placement** (group 1 closest): 500 × 10 + 100 × 30 + 50 × 50 = 10,500 m a day.
> **Saving:** 18,000 m, or 63%, without buying equipment.
> **Both figures** count one way. Counting the return trip doubles them, and the percentage saved stays the same.

Two other methods make a warehouse faster. **Cross-docking** moves goods from the inbound truck to the outbound truck without putting them on shelves. **Managed random storage** lets goods go into any empty slot, as long as the system records the right place.

## 4. Retail shops

A shop wants customers to **see more goods**. So supermarkets often put essentials such as milk deep inside, and impulse items at the checkout and at shelf ends. That answers the opening question: a warehouse minimises distance, while a shop maximises the goods customers see. Another very practical reason is that milk fridges need to stand next to the cold area at the back.

This approach has limits. Older people and people with disabilities need wide aisles and places to rest. If customers are annoyed, they will buy online.

The **servicescape** has three parts: ambient conditions (light, noise, smell), spatial arrangement and function, and signs and symbols.

## 5. Offices

An office needs a flow of information, not a flow of materials. Open space speeds up exchange but is noisy. A common solution is zoning: team areas, quiet areas, small meeting rooms and phone rooms.

> [!WARNING] Common exam mistakes
> **Using total task time as the cycle time.** Cycle time is the available time divided by demand.
> **Breaking the task order** to make tasks fit a station.
> **Rounding the number of stations down.** 3.1 stations means at least 4.
> **Putting high-value goods near the warehouse door.** The criterion is the number of picks, and high-value goods need a secure place.

## Practice and end-of-chapter check

1. A day has 27,000 seconds, 300 products are needed and total task time is 315 seconds. Find the cycle time and the minimum number of stations.
2. That line uses 4 stations. What is its efficiency?
3. Two rooms exchange 40 trips and are 30 m apart. If they are moved to 10 m apart, how many metres are saved each day?

*Answers: (1) 90 seconds, 3.5 rounded up to 4 stations. (2) 315 divided by 360 = 87.5%. (3) 40 × 20 = 800 m.*

---

### Open resources for further reading
- [LibreTexts, Process Design](https://biz.libretexts.org/Bookshelves/Management/Introduction_to_Operations_Management/06%3A_Process_Design).
- [Operations Management (Fanshawe College)](https://ecampusontario.pressbooks.pub/opsmgmt/), the chapter on facility layout.`,lrjxdxcmak:oe,y5m6jjvbld:ae,"1evy5x2bsd1":"How is cycle time calculated?","1vfmg4vbk81":"Available working time per day divided by demand per day.",ab8uyrnml1:se,"1uqqha2eoim":"Total task time divided by cycle time, rounded up.","29i1bcqt6du":"How is line efficiency calculated?","29p2q5n6m16":"Total task time divided by the product of the number of stations and the cycle time.","28rezklltaz":"In a warehouse, which goods should be closest to the door?","2fovlje0znl":"Goods picked most often, not the most expensive goods.","1qd91bey8sd":"What are the benefits of a cellular layout?","23h6o5xkh5p":"Less movement, less work in process, faults that are easy to see, and one person can watch several machines.","1a5qd74otb9":"Which layout is usually used to build a large ship?","8pquppkk47":"Product layout",iqajd6hafw:ie,"27tw6qatk8g":"Cellular layout","24vn7v3s54i":"Fixed-position layout","2bhbih7eoej":"The ship is too large to move, so people, machines and materials must come to it.",fhzmrfqgp3:re,jcwiojp5cn:he,"1wb9elfv1k3":"42 seconds","23tc5dd5fu8":"70 seconds","1ybo60yoz19":"168 seconds","25awsl7lrjs":"25,200 divided by 420 = 60 seconds per product.",hrt7ebt909:de,"1ycn21bmyk8":"260 divided by (6 × 50) = 260 divided by 300 = 86.7%.",n263efh8de:ce,"29nwhhoax3a":"13,000 m","1y0r8uqbd2y":"16,000 m","2322uuptdte":"7,000 m",fun9q54w1b:le,"169q1hcco48":"X in the near zone: 300 × 10 + 100 × 40 = 3,000 + 4,000 = 7,000 m.",eismhiln8w:ue,"1flvnk0ukxa":"Because workers are 180 times faster","1txf83dedp2":"Because the figures must be wrong",fz8fx50ap2:me,"3222h4lsal":"Because inspection is skipped","1j2lqjy1q8r":"The pace of output is set by the slowest station. Total labour hours are shared among many stations working in parallel.","10lgt58sat1":"To balance the line better, a manager wants to remove the emergency stop button at two stations. You should:","1ixxxdnx0xj":"agree because efficiency rises","1424ysvxlva":"remove it only on the night shift","10y3h0nqojs":"agree if the workers do not object","16iddozu1am":"keep the stop buttons and find other ways to cut handling time","1vp5ngpf8p":"Workplace safety is a mandatory requirement. Line balancing must come from better motions and task assignment.",ir8l8ifom3:pe,"1k8ala1ybqq":`> Question for this lesson: **a supplier gives 4% off if you buy 500 units instead of 100. Is it right to accept at once?**

After this lesson you can decide whether to take a discount, when to reorder and how much to buy for one-season goods *(CLO1, CLO2)*.

## 1. Quantity discounts

With a discount, total cost must **include the purchase cost**. Holding cost is usually a percentage $i$ of the unit price, so a lower price also slightly lowers the holding cost per unit.

**Steps:** calculate the EOQ for each price level. If the EOQ is below the minimum quantity of that price level, take exactly the minimum. Then compare total costs.

> [!EXAMPLE] Example 1: Three price levels (unit: thousand dong)
> **Data:** demand 1,000 units, cost per order 100, holding cost 20% of the unit price.
> **Price 100 when buying under 200 units:** EOQ 100. Total: 100,000 + 1,000 + 1,000 = 102,000.
> **Price 98 from 200 units:** the EOQ is 101, not enough, so buy 200. Total: 98,000 + 500 + 1,960 = 100,460.
> **Price 96 from 500 units:** 500 must be bought. Total: 96,000 + 200 + 4,800 = 101,000.
> **Conclusion:** buy 200 units each time. The deepest discount is not the cheapest choice.

That answers the opening question. Beyond the numbers, also ask: is there room in the warehouse, will the goods expire, and would 500 units tie us to an old model?

## 2. The economic production quantity (EPQ) model

When you **make the item yourself**, stock arrives gradually while you keep selling. The highest stock level is therefore lower than the production lot.

$$Q^* = \\sqrt{\\frac{2DS}{H \\left(1 - \\frac{d}{p}\\right)}}$$

$d$ is demand per day, $p$ is production capacity per day.

> [!EXAMPLE] Example 2: How large should each production lot be? (costs in thousand dong)
> **Data:** demand 10,000 units a year, which is 40 units per working day. The workshop makes 100 units a day.
> **Machine setup cost:** 300 per lot. **Holding cost:** 10 per unit per year.
> **Lot size:** the square root of (2 × 10,000 × 300 divided by (10 × 0.6)) = 1,000 units.
> **Each lot takes** 1,000 divided by 100 = 10 days. During those 10 days, 400 units are sold.
> **Highest stock level:** 600 units. The warehouse needs room for 600, not 1,000.

## 3. The reorder point

EOQ answers **how much to order**. The **reorder point (ROP)** answers **when to order**.

$$ROP = d \\times L + Z \\sigma \\sqrt{L}$$

$L$ is the lead time in days, $\\sigma$ is the standard deviation of daily demand, and $Z$ depends on the service level you want. The added part is the **safety stock**.

> [!EXAMPLE] Example 3: When should we reorder?
> **Data:** 20 units sold a day, lead time 5 days, standard deviation 4 units a day.
> **Demand during the lead time:** 20 × 5 = 100 units. **Deviation over 5 days:** 4 × 2.236 = 8.9.
> **Service level 95%** (Z = 1.65): safety stock 15, reorder when 115 units are left.
> **Service level 99%** (Z = 2.33): safety stock 21, reorder when 121 units are left.
> **Comment:** 4 more percentage points of service cost 40% more safety stock.
> **A cheaper way:** cut the lead time from 5 to 2 days, and safety stock at the 95% level falls to about 9 units.

## 4. Marginal analysis

Some goods sell for only **one season**: mooncakes, new year calendars, newspapers, Tet flowers. Buy too few and profit is lost, buy too many and there is a loss. We look at each extra unit:

- **Marginal profit (MP):** the profit if that unit is sold.
- **Marginal loss (ML):** the loss if it is not sold.

Buy one more when the probability of selling it is high enough:

$$P \\geq \\frac{ML}{MP + ML}$$

> [!EXAMPLE] Example 4: How many boxes of mooncakes? (unit: thousand dong)
> **Each box** costs 100, sells for 150, and leftovers can be cleared at 70. MP = 50, ML = 30.
> **Probability threshold:** 30 divided by (50 + 30) = 0.375.
> **Probability of selling at least:** 100 boxes is 1.00, 110 boxes is 0.85, 120 boxes is 0.60, 130 boxes is 0.35, 140 boxes is 0.10.
> **Decision:** stock 120 boxes, because 0.60 is still above 0.375 but 0.35 is not.
> **If leftovers cannot be cleared:** ML = 100, the threshold is 0.667, so stock only 110 boxes.

Goods with high profit and low loss should be stocked above the average demand. Goods with low profit and heavy loss should be stocked below it. The result also works for hotel bookings and in-flight meals. Here the forecast of Chapter 2 gives the probability, and inventory gives the decision.`,o1mjvbyayr:fe,"1ioughk9dei":"What are the four kinds of inventory cost?","1vfdgy7pazp":"Purchase cost, ordering cost, holding cost and shortage cost.","1hlf5zk2frr":"What is ABC classification based on?",m7bw719bty:ge,zqbb6zzfbk:ye,"1kdioi2z86b":"Annual ordering cost equals annual holding cost, and their total is at its lowest.","281hosvyd1s":"What does the reorder point consist of?","26ylu6swx39":"Demand during the lead time plus safety stock.",g137ckzd42:we,zda3upa3go:be,g6gkwpbx51:ve,"1ot19xvmoav":"Gross requirement minus usable stock, minus scheduled receipts.",jms7bsl9w6:ke,"1t53gimo4pr":"have names starting with the letter A","7nfi60cfe7":"are few in number but hold most of the value",ejs73bvqiy:Te,"2da97pifkf5":"always spoil fastest",sjzlk0n7bl:xe,lqmd837o65:Ae,"1lvpp9h57xu":"141 units","2b4mkcjo4e4":"400 units","2fwjjcdswqi":"200 units",b7o8pnzrb9:qe,"2b2x5kw1an4":"The square root of (2 × 2,000 × 80 divided by 8) = the square root of 40,000 = 200.","1eu3wswej35":"Sales are 50 units a day, the lead time is 6 days and the safety stock 40 units. The reorder point is:","1ugx7j0uyir":"340 units",ooln6cxp1c:Ce,"5ayjqy9jp1":"90 units",pvf60q7sp2:Ee,"81hhzg2g7l":"50 × 6 + 40 = 340 units.",ayjqjohts7:Se,"20jm8myspsc":"0.33","1qybcnephwx":"0.40","24fjeuvacaf":"0.50","1enourvk14l":"0.67","131yb1lcaev":"MP = 40, ML = 80. The threshold is 80 divided by 120 = 0.67.",j4iwk4dui3:je,qonkuoc350:Pe,"1o5kq6635hl":"The warehouse holds 200 cartons of expired milk. The accountant suggests recording them as good stock so the report shows no loss. You should:","133mrer9qnf":"agree, because the figures are only internal","8256c0n7g4":"write down the value, destroy the milk under the rules and find out why it was left over","22wc1nezvpa":"relabel the expiry date",bjxdvxrbu0:Le,"229ph64164l":"False records are fraud, and selling or giving away expired goods harms health. Handle it properly and fix the way orders are placed.","12hnhelfd6n":`> Question for this lesson: **first come, first served sounds very fair. Why does it often make more orders late?**

After this lesson you can sequence jobs with five rules and compare the results with numbers *(CLO1, CLO5)*.

## 1. What is scheduling?

**Scheduling** decides which job, which person, which machine and what starting time. It is the last step of planning: capacity is planned by the year, aggregate planning by the month, the master schedule by the week, and scheduling by the **hour**.

There are two directions. **Forward scheduling** starts as soon as an order arrives and suits urgent work such as an emergency room. **Backward scheduling** counts back from the due date and suits wedding restaurants or assembly to order.

A **job shop** is the hardest to schedule, because each order follows its own route, times differ and urgent orders always cut in. The scheduler needs four things: the list of jobs, the route of each job, the time on each machine and the due date.

**What to do every day:**

1. Check that materials, tooling and people are ready **before** releasing the order.
2. Load each machine and compare the load with its capacity.
3. Set the sequence at each machine.
4. Follow progress and deal with breakdowns and urgent orders.
5. Record the real times so that the next estimate is better.

A **Gantt chart** draws jobs over time on each machine and shows gaps and overloads at a glance. **Input-output control** compares the work released with the work finished. If more is released than finished, work in process piles up.

## 2. Priority rules

| Rule | Goes first | Strength | Weakness |
| :--- | :--- | :--- | :--- |
| FCFS | The job that arrived first | Fair, easy to understand | Often very late |
| SPT | The shortest job | Lowest average time | Long jobs keep being pushed back |
| EDD | The earliest due date | Smallest maximum lateness | Average time is not the best |
| LPT | The longest job | Useful when sharing jobs among many machines | Usually the slowest |
| CR | The smallest critical ratio | Can be updated every day | Needs fresh data all the time |

> [!EXAMPLE] Example 1: Five orders on one machine (unit: days)
> **Orders (processing time, due date)** in order of arrival: A (5, 10), B (3, 4), C (8, 22), D (2, 12), E (6, 14).
> **FCFS, order A B C D E:** finished at 5, 8, 16, 18, 24. Average 14.2 days. Total tardiness 20, average 4.0.
> **SPT, order D B A E C:** finished at 2, 5, 10, 16, 24. Average 11.4 days. Total tardiness 5, average 1.0.
> **EDD, order B A D E C:** finished at 3, 8, 10, 16, 24. Average 12.2 days. Total tardiness 4, average 0.8.
> **Average number of jobs in the shop:** total completion time divided by total processing time. FCFS 71 divided by 24 = 2.96. SPT 57 divided by 24 = 2.38. EDD 61 divided by 24 = 2.54.
> **Choose** SPT for a lean shop, EDD if lateness is penalised.

That answers the opening question. FCFS looks at neither processing time nor due date. One long job at the front makes every short job behind it wait.

Even so, FCFS still suits **people standing in line**, because customers are very sensitive to fairness. Supermarkets compromise by opening a separate counter for small baskets.

## 3. The critical ratio

$$CR = \\frac{\\text{Due date} - \\text{Today}}{\\text{Working days still needed}}$$

A CR below 1 means the job will be late unless it speeds up. A CR of 1 means just in time. A CR above 1 means there is time to spare.

> [!EXAMPLE] Example 2: On the morning of day 10, which order comes first?
> **Order X:** due on day 20, 8 days of work left. CR = 10 divided by 8 = 1.25, time to spare.
> **Order Y:** due on day 15, 6 days of work left. CR = 5 divided by 6 = 0.83, running late.
> **Order Z:** due on day 18, 8 days of work left. CR = 8 divided by 8 = 1.00, just in time.
> **Sequence:** Y, Z, X.
> **Action for Y:** work overtime or give part of the job to another shop, and **tell the customer today**, not on day 15.

> [!TIP] Vietnam perspective
> The University Medical Center Ho Chi Minh City sees about **8,000 to 8,500 outpatient visits a day**. About 95% of patients book in advance and are spread by day and time slot. Cho Ray Hospital has more than 8,000 visits a day, over 70% of them booked through an app. Dividing the day into time slots is scheduling: it spreads arrivals evenly, so queues are shorter without building more rooms.
> Source: [Viet Bao, September 2026 (in Vietnamese)](https://vietbao.vn/so-luot-kham-tang-ky-luc-hai-benh-vien-lon-nhat-tphcm-van-hanh-nhu-the-nao-607467.html)`,"2skg0gjkzm":`> Question for this lesson: **five jobs all pass through two machines and the total work does not change. What can a new sequence save?**

After this lesson you can sequence jobs through two machines and assign people to jobs at the lowest total cost *(CLO1, CLO5)*.

## 1. Johnson's rule for two machines

All jobs go through machine 1 and then machine 2. The goal is to **finish the last job** as early as possible.

**Four steps:**

1. List the times of all jobs on both machines.
2. Find the **smallest** time in the table.
3. If it is on **machine 1**, place that job as early as possible. If it is on **machine 2**, place it as late as possible.
4. Cross out that job and repeat.

> [!EXAMPLE] Example 1: Cutting, then painting (unit: hours)
> **Jobs (cut, paint):** A (4, 7), B (6, 3), C (2, 5), D (8, 6), E (5, 9).
> **The smallest is 2,** the cutting time of C: C goes first. **Next is 3,** the painting time of B: B goes last.
> **Next is 4,** the cutting time of A: A goes second. **Next is 5,** the cutting time of E: E goes third. D is left.
> **Sequence:** C, A, E, D, B.
> **Cutting finishes at:** 2, 6, 11, 19, 25. **Painting finishes at:** 7, 14, 23, 29, 32.
> **Total time:** 32 hours. The sequence A, B, C, D, E takes 35 hours.
> **The painting machine waits** only 2 hours at the start and then runs without a break.

That answers the opening question. Total working hours do not change, but **the time the second machine waits for the first** changes with the sequence. Three hours are saved with no investment.

**Three machines:** Johnson's rule can be used if the smallest time on machine 1 **or** machine 3 is not less than the largest time on machine 2. Then merge them into two virtual machines: machine 1 plus machine 2, and machine 2 plus machine 3. If the condition fails, use software or an approximate search.

## 2. Assigning jobs to machines and people

With several people and several jobs, one job each, the question is who should do what. With 3 people there are 6 ways. With 8 people there are 40,320 ways. The **Hungarian method** finds the best one without trying them all.

**Steps for the lowest-cost problem:**

1. Subtract the smallest number of each row from that row.
2. Subtract the smallest number of each column from that column.
3. Draw the fewest straight lines that cover all zeros. If the number of lines equals the number of rows, the table is optimal.
4. If not: find the smallest uncovered number, subtract it from every uncovered number, add it where two lines cross, then return to step 3.
5. Choose zeros so that each row and each column has exactly one.

> [!EXAMPLE] Example 2: Three workers, three jobs (cost, unit: hundred thousand dong)
> **An:** job 1 costs 9, job 2 costs 11, job 3 costs 14. **Binh:** 6, 15, 13. **Chi:** 12, 13, 6.
> **Subtract by row:** An 0, 2, 5. Binh 0, 9, 7. Chi 6, 7, 0.
> **Subtract by column** (column 2 minus 2): An 0, 0, 5. Binh 0, 7, 7. Chi 6, 5, 0.
> **Exactly 3 lines** are needed to cover all zeros, so the table is optimal.
> **Matching:** Binh has a zero only at job 1. An takes job 2. Chi takes job 3.
> **Total cost:** 11 + 6 + 6 = 23.
> **Comparison:** matching An 1, Binh 2, Chi 3 costs 9 + 15 + 6 = 30.

## 3. Types of assignment problem

- **Highest profit or sales:** subtract each number from the largest number in the table, then solve as a lowest-cost problem. If the table in Example 2 showed profit, the best matching would be An 3, Binh 2, Chi 1, a total of 41.
- **Different numbers of people and jobs:** add a dummy row or column with cost 0. Whoever gets the dummy job rests for that shift.
- **Forbidden pairs:** set a very high cost, for example when a person without a licence must not run the crane.
- **One person, several jobs:** this is a load allocation problem, usually solved with Solver.

> [!EXAMPLE] Example 3: Four jobs but only three workers
> **Add a dummy worker** with cost 0 for all four jobs, which makes a 4 × 4 table.
> **The job matched** with the dummy worker must be subcontracted or moved to the next day.
> **If job 4 must be done today:** set the dummy worker's cost for job 4 very high, for example 999.
> **Check:** subcontracting one job costs 20, while overtime for An costs 15. Pay the overtime, provided An stays within the legal limit on hours.

## 4. Scheduling services and people

Services cannot be stored, so scheduling is mainly about **matching staff to the hours when customers come**. Four common ways: advance booking, low prices at quiet hours, part-time staff at peak hours and training people who can work at several counters.

Shift schedules affect workers' health and families. Announce schedules early, share night shifts and holidays fairly, and guarantee rest between two shifts. The cheapest schedule found by an algorithm is not always one that people can bear for long.

The **theory of constraints** reminds us that the schedule of the whole shop should follow the bottleneck. An hour lost at the bottleneck is an hour lost for the whole shop. An hour saved elsewhere only creates more work in process.

> [!WARNING] Common exam mistakes
> **Confusing processing time with completion time.** Completion time includes waiting.
> **Counting negative tardiness for early jobs.** In this calculation, a job that finishes early has tardiness 0.
> **Letting machine 2 start before machine 1 has finished that job.**
> **Applying the Hungarian method to a profit table and forgetting to convert it.**

## Practice and end-of-chapter check

1. Three jobs take 6, 2 and 4 days. What is the average completion time under SPT?
2. Today is day 30, the due date is day 42 and 15 days of work are left. What is the CR and what does it mean?
3. Three jobs go through two machines: P (3, 6), Q (7, 2), R (4, 5). What is the sequence under Johnson's rule?

*Answers: (1) 2, 6, 12, average 6.67 days. (2) 12 divided by 15 = 0.8, running late. (3) P, R, Q.*

---

### Open resources for further reading
- [Operations Management, section 15.3: scheduling and Johnson's rule](https://ecampusontario.pressbooks.pub/opsmgmt/?p=1523).
- [MIT OpenCourseWare, Introduction to Operations Management](https://ocw.mit.edu/courses/15-760b-introduction-to-operations-management-spring-2004/).`,"1sv0v2ick5e":"What does scheduling decide?",ip52de4ego:Me,"19jiwhoc5wj":"What is the advantage of SPT?","1rogyhokpwe":"The lowest average completion time and the fewest jobs in process on one machine.","9p7zglk9o6":"When should EDD be used?","67vywmo8di":"When lateness is penalised and the maximum lateness must be kept as low as possible.",weqe7rwomu:Oe,ntb9sigjdv:Ie,ir8chjq75w:ze,"1wllvwvqbi9":"If the smallest time is on machine 1, place the job as early as possible. If it is on machine 2, place it as late as possible.","28yg22xk24e":"What is the Hungarian method for?",z7l3la7nok:We,"1vc3tmfzpor":"The rule that gives priority to the job with the shortest processing time is abbreviated as:",qy2219cvet:$e,"7nne78zy0o":"Three jobs take 5, 1 and 3 days and are done by SPT on one machine. The average completion time is closest to:","1iahqzsnlse":"3.0 days","17cxp8zhlau":"4.7 days",icgcmoy5x7:De,"2dy276opg9k":"6.7 days",fgx1b1qgxm:Fe,fec8w3b3r5:Be,"1q6v8w973mj":"1.2",x0ok6rthkg:"1.7",r5sz2c6csk:He,qklizygfke:"0.5","1oy1ijee3po":"(17 − 5) divided by 10 = 1.2. The order has time to spare.","1c6dd78ka1y":"Four jobs (machine 1, machine 2): M (5, 4), N (1, 6), P (7, 2), Q (3, 8). The sequence under Johnson's rule is:","28hijiwsfzc":"The smallest is 1 on machine 1: N first. Then 2 on machine 2: P last. Then 3 on machine 1: Q second. M is left.",esqcgxtz37:Qe,"9yoxtpl2sb":"Drop one job at random",pdmv0p2tqz:Re,dniwtde3vt:Ne,jjdb31ddf9:Ve,"119z7smd1pm":"The Hungarian method needs a square table. The job matched with the dummy worker must be postponed or subcontracted.","1pwss3qksej":"Scheduling software proposes a night shift followed directly by a morning shift for one nurse because it is cheapest. You should:","1hwreb6jw7x":"approve it because the software has optimised it","6vgx0fpjrl":"approve it if the nurse is young","1kn9vtkjdlc":"add a rest-time constraint and run the schedule again",c4iha1ybzo:Xe,li5xtqh92:_e,h4ooyu6kbe:Ge,"21ab2wkv3xa":"Completeness of content",iwiogmjao:Ue,"1ylqpon1jwq":"Accuracy",uuuzs05imn:Ye,eapvblvdon:Je,qu1xat86m7:Ke,jbpn32i9ap:Ze,ly5av9ykgq:et,"28qoxbkm244":"Presentation skills","14svdxiozuc":"Speaks clearly at a moderate pace, does not read from the slides.","1bj0nu2br06":"Interaction and gestures","2df5kttpwu9":"Looks at the audience, uses natural gestures and keeps attention.","27gnhfvclsm":"Time management","1ulqq4pvwr5":"Presents within 10 to 12 minutes.","1m8qnmhu5op":"Answering questions","1butm4p9ebm":"Answers to the point and is honest when the answer is not known.","1keyc8tfri4":"Teamwork","11qu7xiezug":"All members present, hand over smoothly and support one another.","2804qs1claw":`> Question for this lesson: **Philip Crosby said "quality is free". Inspection, training and good machines all cost money. So what did he mean?**

After this lesson you can explain what quality management is and calculate the cost of quality of an organisation *(CLO1, CLO4)*.

## 1. What is quality?

In the sense used by the ISO 9000 family, **quality** is the degree to which the characteristics of a product or service **meet requirements**. Requirements come from customers, from the law and from obvious expectations that customers do not mention.

So quality does not mean expensive. A pen for 5,000 dong that writes smoothly without smudging is a quality pen. An expensive watch that shows the wrong time is not.

**Eight dimensions** for judging goods: performance, features, reliability, conformance, durability, serviceability, aesthetics and perceived quality. For **services**, customers usually look at five things: reliability, responsiveness, assurance, empathy and tangibles.

## 2. Where is quality formed?

Quality is not born at the inspection stage. It goes through a loop:

1. **Study** customers' needs.
2. **Design:** turn needs into specifications.
3. **Buy** the right materials.
4. **Produce** according to the design.
5. **Inspect**, pack and store.
6. **Sell, install and give warranty service**, then collect opinions and return to step 1.

If the design is wrong, later steps can be perfect and still deliver a product customers do not need. The later an error is found, the more it costs to fix.

**Factors that affect quality.** Internal factors are often remembered as the **4 Ms**: people (Men), methods (Methods), machines (Machines) and materials (Materials). External factors include market demand, the level of technology, government policy, climate and consumer habits.

> [!EXAMPLE] Example 1: Yield falls over many steps
> **A process with 5 steps,** each with a 98% yield.
> **Share of products that pass all 5 steps:** 0.98 to the power of 5 = 90.4%. Out of 1,000 products, about 96 are defective.
> **Raise each step to 99.5%:** 0.995 to the power of 5 = 97.5%, leaving only about 25 defective products.
> **A process of 20 steps at 98% each:** 0.98 to the power of 20 = 66.8%.
> **Lesson:** 98% sounds very good, but the more steps there are, the less it is enough.

## 3. The cost of quality

- **Prevention cost:** training, error-proof design, maintenance, supplier evaluation.
- **Appraisal cost:** inspection, testing, calibrating equipment.
- **Internal failure cost:** scrap, rework, stopped machines, before the product reaches the customer.
- **External failure cost:** returns, warranty, lawsuits, lost reputation.

> [!EXAMPLE] Example 2: Spend more on prevention, lower the total cost (unit: million dong)
> **Revenue:** 10,000 a year.
> **Before improvement:** prevention 50, appraisal 100, internal failure 300, external failure 350. Total 800, or 8% of revenue.
> **After improvement:** prevention 150, appraisal 120, internal 120, external 110. Total 500, or 5% of revenue.
> **Spending 120 more** on prevention and appraisal **removes** 420 of failure cost.
> **Net benefit:** 300 a year, not counting customers who return.

That answers the opening question. What costs money is **doing things wrong**. Money spent on doing things right the first time usually brings back more than was spent. "Free" here means that it pays for itself, not that nothing is spent.

## 4. History and lessons

| Person | Main contribution |
| :--- | :--- |
| Walter Shewhart | Control charts, telling random causes from special causes |
| W. Edwards Deming | 14 points for managers, spreading the PDCA cycle |
| Joseph Juran | Quality planning, control and improvement |
| Armand Feigenbaum | Total quality control |
| Kaoru Ishikawa | Cause-and-effect diagram, quality circles |
| Philip Crosby | Do it right the first time, zero defects |

**Common lessons:** most errors come from the **system**, not from individuals. Leaders must take part. Improvement is daily work, not a campaign.

## 5. Approaches and management systems

1. **Quality inspection:** separates bad goods from good ones. It does not prevent errors.
2. **Quality control (QC):** controls the 4 Ms so that fewer errors arise.
3. **Quality assurance (QA):** has a system and evidence so that customers can trust it.
4. **Total quality control (TQC):** every department takes part.
5. **Total quality management (TQM):** the whole organisation focuses on customers and long-term improvement.

A **quality management system** is the set of policies, processes, responsibilities and records that helps an organisation do things right consistently, without depending on one talented person. Chapter 9 covers the most common system, based on ISO 9001.`,kennggfjfj:tt,m96jjdl18z:nt,"1kekwgsrgip":"What is quality in the ISO 9000 sense?","1sq96yxl79l":"The degree to which the characteristics of a product or service meet requirements.","1ru5new4gm4":"What are the four groups of quality cost?",ld3kjoiqq0:ot,o29jajhsqv:at,y7s5uh6u72:st,jczboh3lk3:it,ysmlhyozdd:rt,"1xjhi612bzf":"What are the five S's?","1efhbl1z8vm":"Sort, set in order, shine, standardise and sustain.","5gz2kvnsg5":"What does a Pareto chart help with?","1hxmll4rev1":"It shows the few causes behind most of the problem, so that they are fixed first.","12ozt8lcjsh":"The cost of training workers to avoid errors belongs to:",wc9w9eykcl:ht,"2ey9x70tvdm":"appraisal",p73tpg0oe4:dt,"23h41pp6rgj":"external failure","22mtcs8k8xr":"Prevention cost is spent in advance so that errors do not happen.",hz631l28x4:ct,"106aixkbjj6":"200.58",borkv992w8:lt,dyeuoneqzm:ut,x6gp1cj2vm:mt,"24ausck1a2g":"The specification is 40 to 52, the mean 48, the standard deviation 1.5. Cpk is closest to:","3fjejq4fj1":"1.33","2fp03o1zvk":"0.89","1jei7c2pron":"1.78","19jq2x3ekrf":"(52 − 48) divided by 4.5 = 0.89 and (48 − 40) divided by 4.5 = 1.78. Take the smaller number.","294b5yov9ah":"Before improvement, quality costs were prevention 20, appraisal 30, failure 150. After improvement they are 50, 40 and 60 (million dong). The total cost fell by:","18apxq22a1m":"90 million dong","25qxjgmedbe":"40 million dong",cgnbjvvl5:pt,"1z9hr9ofw6i":"150 million dong","192e9vuj4ve":"It was 200 and is now 150, a fall of 50 million dong.","101or20b6l4":"A sample mean lies inside the control limits and there is no unusual pattern. The operator should:","1p29dqmktna":"adjust the machine to the exact centre",n0hwqo1f0i:ft,"1iv54tw3mg4":"reject the whole lot","1x1j9onnxuo":"let the machine run and keep sampling on schedule","1iheorsjg3o":"Random variation is normal. Adjusting without need increases variation.",btdfz3kqrh:gt,"2c6za8djtpa":"Wait for complaints, then act","2bzr13zzx70":"Cut the price to sell the rest quickly",svyq65s5zq:yt,njqt3e8e7h:wt,"1c8jc2i8gol":"User safety comes before cost. The search for the root cause continues in parallel once the risk has been blocked.","1jzm4418yhl":`> Question for this lesson: **two companies both hold ISO 9001 certificates, but one keeps getting goods returned. Is the certificate meaningless?**

After this lesson you can explain what ISO 9001 certifies and write measurable quality objectives *(CLO1, CLO4)*.

## 1. The ISO 9000 family

**ISO** is the International Organization for Standardization. ISO writes standards, it **does not issue certificates**. Certificates come from independent certification bodies.

| Standard | Used for |
| :--- | :--- |
| ISO 9000 | Explains concepts, principles and vocabulary |
| ISO 9001 | States the **requirements** of a quality management system, used for certification |
| ISO 9004 | Guidance on improving the quality of an organisation for sustained success |
| ISO 19011 | Guidance on auditing management systems |

ISO 9001 applies to every kind of organisation: factories, hospitals, schools, government offices. The standard says **what must be achieved**, and the organisation chooses how.

The most important point: ISO 9001 certifies the **management system**, not the **product**. It says that the organisation has a consistent way to meet requirements and correct errors. If the organisation sets low goals or writes records only for show, products can still be poor. That answers the opening question. A certificate means something when the system is really used every day. Also ask: which activities are in the certified scope, who issued it, is it still valid?

## 2. Seven quality management principles

1. **Customer focus.**
2. **Leadership:** leaders create a shared purpose and the conditions for people to achieve it.
3. **Engagement of people.**
4. **Process approach:** manage activities as a linked chain.
5. **Improvement.**
6. **Evidence-based decision making.**
7. **Relationship management** with suppliers and other interested parties.

You have met these principles in earlier chapters: processes in Chapter 1, evidence from data in Chapter 2, improvement in Chapter 8.

## 3. The PDCA cycle

- **Plan:** set objectives, identify processes, risks and resources.
- **Do:** carry out the plan.
- **Check:** measure and compare with the objectives.
- **Act:** correct and improve, then start a new cycle.

> [!EXAMPLE] Example 1: A quality objective for a delivery company
> **A vague objective:** "improve delivery quality".
> **A measurable objective:** "on-time delivery of 95% in quarter 2, the warehouse manager is responsible".
> **Check:** 500 orders, 460 on time, or 92%.
> **Gap:** 95% of 500 is 475 orders, so 15 orders are missing.
> **Analysis of the 40 late orders:** 26 left the warehouse after 15:00, 9 had a wrong address, 5 had other reasons.
> **Act:** move the order cut-off time to 14:00. Saving just 15 of those 26 orders is enough to reach the objective.

## 4. Risk-based thinking

The standard asks organisations to think ahead about **risks** (what could spoil the objectives) and **opportunities** (what could help do better). A simple way is to score likelihood and impact from 1 to 5 each and multiply them.

> [!EXAMPLE] Example 2: A risk table for a school kitchen
> **The fridge fails over the weekend:** likelihood 3, impact 5, score 15.
> **Staff do not wash hands properly:** likelihood 4, impact 5, score 20.
> **Too few napkins are delivered:** likelihood 4, impact 1, score 4.
> **Priority:** deal with hand washing first, with a basin at the entrance, picture instructions and random checks.
> **After two months:** likelihood falls to 2, the score to 10. It must still be watched because the impact has not changed.
> **Limit:** scores are estimates. A risk that could kill someone must always be handled, even with a low score.

ISO 9001 does not require this scoring table. You only need to show that you have identified the risks and taken action in proportion.

## 5. Benefits and limits

**Benefits:** work depends less on one person, errors are fixed at the root, the organisation qualifies for tenders or large customers, new staff learn faster. **Costs:** staff time, consultants, audit fees, upkeep of the system. **Common traps:** writing too many papers that no one reads, tidying up only before the audit day, treating it as the business of the quality department alone.`,"28ipqcqyo14":`> Question for this lesson: **the textbook teaches ISO 9001:2015, but the 2026 edition is already out. Which one should you study and apply?**

After this lesson you can plan how to build a system based on ISO 9001 and know what must be changed in the transition *(CLO4, CLO5)*.

## 1. The structure of ISO 9001

The first three clauses cover scope, normative references and terms. The requirements are in clauses 4 to 10, arranged along the PDCA cycle:

| Clause | Content | PDCA |
| :---: | :--- | :--- |
| 4 | Context of the organisation, interested parties, scope | Plan |
| 5 | Leadership, policy, roles | Plan |
| 6 | Planning, risks and opportunities, objectives, changes | Plan |
| 7 | Support: resources, competence, awareness, documented information | Do |
| 8 | Operation: customer requirements, design, purchasing, production, delivery | Do |
| 9 | Performance evaluation: measurement, internal audit, management review | Check |
| 10 | Improvement, nonconformity and corrective action | Act |

## 2. What does the 2026 edition change?

ISO 9001:2026 was published on **16/09/2026** and replaces the 2015 edition. The structure, the process approach, PDCA and risk-based thinking are all kept. The main changes, as summarised by certification bodies:

- **Leadership and awareness (5.1.1, 7.3):** new requirements on **quality culture** and **ethical behaviour**.
- **Risks and opportunities (6.1):** split into separate parts so that opportunities are not forgotten.
- **Managing change (6.3):** clearer requirements.
- **Climate change (4.1, 4.2):** the 2024 amendment is now fully part of the standard.
- **Improvement (10.1):** two old subclauses on improvement are merged.
- **Annex A:** more explanation for a common understanding.

> [!TIP] Vietnam perspective
> Vietnamese businesses that hold an ISO 9001:2015 certificate have **three years** to make the transition. Under the plan published by certification bodies, 2015 certificates lose their validity after **30/09/2029**. First-time certification to the 2015 edition is possible only until **31/03/2028**. Ask your certification body when it will be accredited to audit against the 2026 edition.
> Source: [DNV, 2026](https://www.dnv.us/assurance/Management-Systems/new-iso/transition/iso-9001-revision/), [Qfacts, 2026](https://qfacts.be/blog/iso-9001-2026-what-changes)

That answers the opening question. Study the **common structure** of the two editions, because most of it is the same. If you build a new system from now on, follow the 2026 edition. If you hold a 2015 certificate, do not rush to drop it, plan the transition.

## 3. Steps to build the system

1. **Leaders commit**, choose the scope and the person in charge.
2. **Gap analysis:** compare the current state with each clause.
3. **Draw the process map**, name process owners and measures.
4. **Identify risks, opportunities** and quality objectives.
5. **Write just enough documents:** policy, key procedures, forms.
6. **Train and run a trial** for at least a few months to have real records.
7. **Internal audit** and **management review**.
8. **Certification audit** in two stages: a document review, then an on-site audit.
9. **Maintain:** a surveillance audit every year, recertification after three years.

> [!EXAMPLE] Example 1: A 9-month plan for a company of 60 people
> **Month 1:** the gap analysis shows that 38 of the 60 requirements on the internal checklist are met, or 63%.
> **Months 2 to 4:** fix the 22 missing points, starting with those that affect customers and safety.
> **Months 5 to 7:** trial run, collect records. **Month 8:** internal audit and management meeting.
> **Month 9:** certification audit.
> **Estimated effort:** a team of 5 people, 4 hours each per week for 36 weeks = 720 hours.
> **Note:** the figure of 60 requirements is how the company divided its own checklist, not a number in the standard.

## 4. Nonconformity and corrective action

A **correction** deals with the error that has just happened. A **corrective action** removes the cause so that the error does not come back. The two are different, and both are needed.

> [!EXAMPLE] Example 2: A customer received 120 boxes with wrong labels
> **Correction:** replace the 120 boxes, apologise to the customer, check 480 boxes of the same lot still in the warehouse.
> **Ask why:** the labels were wrong because a worker took the wrong roll. The mistake happened because two similar rolls lay side by side. They lay side by side because no place was defined for them.
> **Corrective action:** separate the label areas and add a scan before printing.
> **Check the effect after three months:** 0 errors in 9,000 boxes.
> **The wrong way:** write "the worker has been reminded" and close the file.

## 5. Auditing and ethics

Auditors must be **independent** of the work they audit, rely on evidence and keep information confidential. An audit looks for weak points in the system, not for individuals to blame. Backdating records, buying certificates and advertising beyond the certified scope all deceive customers.

> [!WARNING] Common exam mistakes
> **Saying a product is ISO 9001 certified.** Only the management system is certified.
> **Saying ISO issues certificates.** Independent certification bodies do.
> **Listing eight principles.** Since the 2015 edition there have been only seven.
> **Treating the repair of defective goods as corrective action.** The cause must be removed.

## Practice and end-of-chapter check

1. The objective for on-time delivery is 96%. Out of 250 orders, 235 were on time. How many more were needed?
2. A risk has likelihood 2 and impact 4. What is its score, compared with a risk of 3 and 3?
3. Which clause covers internal audit, and which step of PDCA is it?

*Answers: (1) 240 − 235 = 5 orders. (2) 8, lower than 9. (3) Clause 9, the Check step.*

---

### Open resources for further reading
- [ISO, ISO 9000 family](https://www.iso.org/standards/popular/iso-9000-family) and [Quality management](https://www.iso.org/quality-management).
- [eScert, ISO 9001:2026 changes and transition](https://escert.com/en/blog/iso-9001-2026-changes-and-transition/).`,"1vju6i3mbe":"What does ISO 9001 certify?","1s06jo0e250":"The quality management system of an organisation, not its products.","1fff8400h02":"What are the seven quality management principles?","36xpag6brw":"Customer focus, leadership, engagement of people, process approach, improvement, evidence-based decision making and relationship management.","19v5yootq3q":"What are the steps of PDCA?",yaf57ds6df:bt,hljslo8497:vt,"1gk0hf7xltl":"Clauses 4 to 10.","19zo7peflee":"What does ISO 9001:2026 stress more for leaders?","178a8jmmrgy":"Quality culture and ethical behaviour.",rmw3nb509o:kt,y6qcdv4ke7:Tt,"15581945ujt":"Which standard states requirements and is used for certification?","1f74ttc1emr":"ISO 9000 covers vocabulary, ISO 9004 and ISO 19011 are guidance. Only ISO 9001 states requirements for certification.","17fwzrkd6g4":"The objective is a defect rate of at most 2%. This month 1,500 products were checked and 42 were defective. The right entry at the Check step is:","1etvy2f5qei":"Defect rate 2.8%, objective missed, 12 products over","5znzwrrem7":"Defect rate 2.8%, objective met",lkuatwa2nb:xt,hc5yokv26e:At,"16ibkxsexlu":"42 divided by 1,500 = 2.8%. The allowed level is 30 products, so it is 12 over.","172iyqw4ing":"Two risks: P has likelihood 2 and impact 5. Q has likelihood 4 and impact 3. By multiplying the scores, priority goes to:",ckwg18ahcf:qt,yfmqivly4v:Ct,"14oh5ffu57e":"Neither",ird3s5vgkn:Et,"1guepxq45je":"P scores 10 and Q scores 12. Even so, review P if it could cause serious harm.","23w48gqbvd7":'A company advertises "our soft drink is ISO 9001 certified". The sentence is wrong because:',"2ek36osz5ly":"ISO 9001 is only for steel mills","1eix20mfytc":"ISO 9001 certifies a management system, not a product","2frugeq76x7":"ISO 9001 has been abolished","2f72sp3dieh":"only government offices can have ISO 9001","8tzeku8zxh":"The company may say that its management system is certified, together with the scope, but not that the product is certified.",q1gy5spfyn:St,"1z65ce69krl":"Regard it as invalid at once",bv4kjq81nn:jt,"2dh1l6fgt2k":"Keep using it and plan the move to the 2026 edition within the allowed time","130s2epspiz":"Send it back to ISO in Geneva","5ikj2pmgp8":"There is a three-year transition period. Under the published plan, 2015 certificates lose their validity after 30/09/2029.","1gtn2he8epe":"Before the audit day, the team leader asks you to sign inspection records for three months in which no inspection was done. You should:","1ljnimse7a2":"sign, because everyone does it",orevg82ypw:Pt,"1pew4nwwecw":"delete all the forms",k8k398vh63:Lt,"1gtiy9s1i92":"False records are fraud. Reporting the gap honestly lets the system be fixed and protects your credibility in the audit.",ocqa8zbipw:Mt,mcfa1mot1o:Ot,"1fl0ew0cng0":"All six parts are present, balanced and logically linked.",aeggdsy0yy:It,"4axhfizh14":"Data with clear sources, correct calculations, and the right use of operations tools, quality tools and ISO 9001.","1kz64dorml4":"Reasoning",etzle85ilh:zt,"25ichzbc2kt":"Conclusion",okj82kmjii:Wt,dup2wxishl:$t,"13fd1hzc1nf":"Clear writing, correct APA 7 citations, real sources and an appendix with the spreadsheet.",p6nlw206fk:Dt,"25824y1kegk":"64 products per labour hour","9fdk2ox9i5":"8 products per labour hour",lix5y4oe4s:Ft,"1ebztmx6pbj":"0.125 products per labour hour",imf1x1udzc:Bt,gxw8vkgxcr:Ht,"5lys2ygok8":"double the output","26isnu7yd2w":"make drying faster","2472f3g5733":"not raise output","1ab2xchnjw2":"shorten the drying time",korftxzwhr:Qt,"1swag6nsn85":"The forecast this month is 300, the actual is 340 and the smoothing constant is 0.3. The forecast for next month is:","7ip5obq2ld":"300 + 0.3 × 40 = 312.","2blcibcyjm6":"The trend equation is 50 + 6x, where x is the number of the year. The forecast for year 7 is:","1cr16iq8jfr":"Why should the tracking signal be followed and not only MAD?","14f5cdsrp6h":"Because MAD is always 0","1wuqzgzimi2":"Because MAD is only for services",v3qpatmiip:Rt,"1ysu53kelqs":"Because the tracking signal needs no data","2axruqs2d0m":"MAD uses absolute values, so the sign is lost. The tracking signal keeps the sign and detects errors in the same direction.",es9uzjl7tv:Nt,mgys1ohia1:Vt,"244yaubya7b":"7,500 products",t5brf984e0:Xt,"1ui0muhzlg4":"1,875 products",i7pnbnf83k:_t,eraq9o93ix:Gt,rw62iryg8k:Ut,"1ggdafm87w2":'The main benefit of "build small and leave room to expand" is that it:',"2cotl1n95qa":"always gives the lowest cost per product","1bq5podnhwt":"needs no demand forecast","1ujyfw58f3i":"removes every risk","19lipohi3so":"keeps the right to decide after learning more about the market",wkiln28n7h:Yt,"21oi6ayzb8w":"Place K costs 2 + 0.08 × Q and place L costs 5 + 0.05 × Q (billion dong, Q in thousand products). For a plan of 120 thousand products, choose:","1k2pl9lce3o":"L, at 11 billion dong","6nk2ofiw0e":"K, at 11.6 billion dong","27qzvlsrpvb":"K, at 9.6 billion dong","25eh37p1w0q":"L, at 6 billion dong","5cvf9ugqio":"K costs 2 + 9.6 = 11.6. L costs 5 + 6 = 11. Choose L.",cgb9tfjnja:Jt,"22z4ema6ctw":"420 divided by 90 = 4.67, rounded up to 5.","1crk5y53qzc":"Demand is 4,500 units a year, the cost per order 40, the holding cost 4. The EOQ is:","20p1yvxilvm":"212 units","1o2mwtnscnh":"900 units","21e42fgk6nx":"The square root of (2 × 4,500 × 40 divided by 4) = the square root of 90,000 = 300.","20gnkubckhv":"Which item is an external failure cost?","1bj728999mo":"Training workers","2a3k1hq19rd":"Inspecting incoming materials","2eurqssply4":"Reworking a product before delivery","1scfc7ssb9p":"Exchanging goods for customers and warranty service",jgqg7d0riu:Kt,"1p4xi38sqvo":"The specification is 95 to 107, the standard deviation 1.6 and the mean is exactly in the middle. Cp is closest to:","7nsrsoavtl":"1.25",vduncan9bv:Zt,"2a98gn26rce":"0.80",ggs4kad4tq:en,"7moqh4bajr":"(107 − 95) divided by (6 × 1.6) = 12 divided by 9.6 = 1.25.","1200mzgg4uc":'In ISO 9001, "management review" belongs to which step of the PDCA cycle?',"272po681eqh":"Plan",be4nc0wj4h:tn,"1p27v8w6cdu":"Do",kmv2w0wo1f:"Act","1eee857edo":"Management review is in clause 9, performance evaluation, which matches the Check step.","25nrm27byve":"A supplier is 15% cheaper but uses child labour. The right decision is to:","1w0bt41t6ia":"buy but not disclose it","2dtzus9ce4h":"buy half the quantity","315s6fsh99":"not buy and choose a supplier that obeys the law","1k9vtjdcqrb":"buy until the press reports it","1i0tab381rd":"The law and human rights are mandatory conditions when choosing suppliers, not an item that merely loses points.","29afcxd8yr0":"Your group finds a wrong formula in the essay you submitted, and it reverses the conclusion. You should:","6q87plnhk5":"stay silent because the lecturer has not noticed","6h7uunpr3q":"change the original data to fit the old conclusion","9k11jntp7b":"blame the AI tool","1fdel8666so":"tell the lecturer, point out the error and submit a corrected version","11iyrng31bz":"Honesty with data is a professional requirement. The people who sign the work are responsible for the result, even when AI was used.","1wg8bhfqcc4":"Welcome to Production and Quality Management (077432)!","15ffvqxhcv2":"The course has 9 chapters and follows syllabus 077432, with data and laws updated to December 2026. You only need basic arithmetic and a spreadsheet. Start with the 9-week study guide, then go to Chapter 1. You can ask questions in the Q&A section of each lesson."};export{se as ab8uyrnml1,q as abvondwe6d,It as aeggdsy0yy,Se as ayjqjohts7,S as b4s4udft3d,H as b5zn10xs1u,qe as b7o8pnzrb9,F as bblaydcz1z,tn as be4nc0wj4h,Le as bjxdvxrbu0,lt as borkv992w8,gt as btdfz3kqrh,jt as bv4kjq81nn,ne as c1f6wcvtxq,Xe as c4iha1ybzo,Jt as cgb9tfjnja,pt as cgnbjvvl5,qt as ckwg18ahcf,k as d40v1stn6p,sn as default,p as di89q9gtpm,Ne as dniwtde3vt,$t as dup2wxishl,ee as dwvrlrxhsr,ut as dyeuoneqzm,Je as eapvblvdon,ue as eismhiln8w,Te as ejs73bvqiy,b as ekopbuca55,Gt as eraq9o93ix,Nt as es9uzjl7tv,Qe as esqcgxtz37,zt as etzle85ilh,f as f41o4xk9au,s as fa3gqjzayb,Be as fec8w3b3r5,Fe as fgx1b1qgxm,re as fhzmrfqgp3,le as fun9q54w1b,M as fx6e30a3ak,me as fz8fx50ap2,we as g137ckzd42,ve as g6gkwpbx51,en as ggs4kad4tq,Ht as gxw8vkgxcr,h as h1jmecosuy,Ge as h4ooyu6kbe,te as h7muzpic9f,At as hc5yokv26e,o as hf0a5ksln1,l as hgyr9usp94,vt as hljslo8497,de as hrt7ebt909,ct as hz631l28x4,N as i3lyc89gph,_t as i7pnbnf83k,n as ia9mac4t1o,De as icgcmoy5x7,Bt as imf1x1udzc,Me as ip52de4ego,ie as iqajd6hafw,ze as ir8chjq75w,pe as ir8l8ifom3,Et as ird3s5vgkn,Ue as iwiogmjao,je as j4iwk4dui3,Ze as jbpn32i9ap,he as jcwiojp5cn,it as jczboh3lk3,c as jdzvr5xejs,Kt as jgqg7d0riu,Ve as jjdb31ddf9,ke as jms7bsl9w6,Lt as k8k398vh63,tt as kennggfjfj,an as kmv2w0wo1f,Qt as korftxzwhr,ot as ld3kjoiqq0,_e as li5xtqh92,Ft as lix5y4oe4s,xt as lkuatwa2nb,L as lm31n8jco0,V as lqhha0xs5i,Ae as lqmd837o65,oe as lrjxdxcmak,W as lx7qi357l4,et as ly5av9ykgq,Y as m5n39yh3ph,ge as m7bw719bty,nt as m96jjdl18z,Ot as mcfa1mot1o,Vt as mgys1ohia1,$ as mv5saymm6c,ft as n0hwqo1f0i,ce as n263efh8de,wt as njqt3e8e7h,w as noxtvm36mo,Ie as ntb9sigjdv,fe as o1mjvbyayr,at as o29jajhsqv,Mt as ocqa8zbipw,Wt as okj82kmjii,a as okoo32efw4,Ce as ooln6cxp1c,Pt as orevg82ypw,O as p0on7l8sjd,m as p2x8tllo4i,Dt as p6nlw206fk,dt as p73tpg0oe4,Re as pdmv0p2tqz,_ as phxnkcfby1,Ee as pvf60q7sp2,St as q1gy5spfyn,y as q9msurqja1,D as qd2yuouvh1,on as qklizygfke,C as qlm1o6a0ko,Pe as qonkuoc350,G as qq6c3j683g,Ke as qu1xat86m7,$e as qy2219cvet,x as r0t7ikorpi,He as r5sz2c6csk,K as rjeb3eclur,kt as rmw3nb509o,d as rsm3lknvd7,u as ruj7b4mn0h,Ut as rw62iryg8k,X as s2nd9bnozs,xe as sjzlk0n7bl,yt as svyq65s5zq,Xt as t5brf984e0,Q as t76g4qzvnu,t as taw7vjpay2,I as teoc2rnphe,R as twnrvt3be2,B as u739l6vb52,r as unftd3qeib,Ye as uuuzs05imn,j as v22fcv6lwb,Rt as v3qpatmiip,Zt as vduncan9bv,v as vo14q4e10b,U as vprophkpxi,e as w2mhstbm5p,ht as wc9w9eykcl,P as welrctpfjd,Oe as weqe7rwomu,Yt as wkiln28n7h,T as wtx8w3tuh1,A as wuka5z70am,i as wy9qfpf55j,nn as x0ok6rthkg,mt as x6gp1cj2vm,g as xpb53utuu0,ae as y5m6jjvbld,Tt as y6qcdv4ke7,st as y7s5uh6u72,bt as yaf57ds6df,Ct as yfmqivly4v,rt as ysmlhyozdd,Z as yxynd5y7j5,z as z0myxn8ifq,We as z7l3la7nok,be as zda3upa3go,J as zn0vaeraze,ye as zqbb6zzfbk,E as zy9qolkpn3};

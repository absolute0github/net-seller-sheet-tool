
**Jay Goodman (Developer):** [00:00:00] Okay, today is March 27th. I am sitting with Jenna and Monica and we are going through the net seller sheet for affiliates title group.

So just when you do talk, kind of speak up so that the, so this can catch everybody talking. All right, so this is the backend here. Okay? And so if there are sheets that are filled out, which there are none, here is a fee configuration. And again, this is kind of like where John and I get stuck. So let me pull up the front end here.

All right, so here's the calculator. All right, so customer would, so this is how this is calculated right now. 

**Monica Harvey (Title officer):** Mm-hmm. 

**Jay Goodman (Developer):** And what I need you guys to do is fill in the blanks. So if there is information that doesn't need to be on the calculator, or there's information here that does need to be on there, that, that's what I want to get at.

So let's just start with [00:01:00] my address, right?

Oh yeah, that's right. I added a thing where if you just start doing that, I'll fill it in. Okay. Sales price, let's say 500,000. Uh, loan amount, 300. All right. 2, 8, 0, 0, 0, 0. And second loan. Let's say it's a 4 0 0 0. Okay, so property information section, is that good? Do we need like the cus 

**Monica Harvey (Title officer):** so the county's pulling Ohio that needs to pull 'cause a lot of our 

**Jay Goodman (Developer):** county, oh, that would need to pull mena.

It 

**Monica Harvey (Title officer):** needs to pull like the actual county or don't have it autofill and make them put it in the 

**Jay Goodman (Developer):** No, that should be auto filling. So in the property information that, that should, that, that should autofill. I don't know why it didn't.

I think it's 'cause I didn't type it in.

I have this

LastPass that it drives me crazy because it,

okay, so if I click this. It should. Let's do this again. So if I type 44, 48, [00:02:00] oh God, I hate 

**Jenna Petrie (Title Officer):** this thing.

**Jay Goodman (Developer):** 44, 48. Of course it still doesn't work.

Okay. So it does populate correctly, and that's just my computer. Like most normal people wouldn't have that. Okay. So the property information, do we need anything else? Do we want like the do, do you? Want the customer's name or any type of reference point for this? Or is that just all you need is the property information?

**Monica Harvey (Title officer):** I think it depends on what we're building it for. If we were building it for our customers to use and like ease of simplicity for them, you need 

**Jay Goodman (Developer):** to speak up, like you need to use your big girl voice. 

**Monica Harvey (Title officer):** For them. We need to have it say with your trust. We need to have it like simple, like this is perfect for.

If we're only doing our clients, if we're gonna be using it for marketing and reaching back out, then we need their information. Okay. Like if we wanna put 'em on a drip campaign or if we wanna do something with the information we're collecting off of this. 

**Jay Goodman (Developer):** A drip campaign. 

**Monica Harvey (Title officer):** Like a automatic email marketing campaign.

**Jay Goodman (Developer):** No, I I, 

**Monica Harvey (Title officer):** but you see what I'm saying? Like, if we're gonna 

**Jay Goodman (Developer):** Yeah, that's what I want to establish. What, what's gonna be beneficial for you guys? [00:03:00] Would it be more beneficial? Forget about the marketing thing. So, but John has said that like people will call, or reorders will call and say, Hey, do you guys have a nut seller sheet?

Right? 

**Jenna Petrie (Title Officer):** Yeah. I wonder if we should put like, who's inputting the information like the name, 

**Jay Goodman (Developer):** so, 

**Jenna Petrie (Title Officer):** so we know like Jessica. 

**Jay Goodman (Developer):** Well here's the thing. So there is like a profile. So I'm actually logged into the site, but if I wasn't logged into the site, so for instance. Um, let's copy this and open up a new no

new inco needle window. What did I just do?

Okay, so.

I should not be logged. I should not have a thing here profile that should say nothing and say that I need to log in. Okay. So right now, like I could go in as just a nobody and say, I've got.

Is like, how like every time I

type it like it, I, I go to do it and it's like, no, sorry. I'm not really interested in helping you.

It's fucking hilarious. Okay,

well, [00:04:00] like wire fees, like how would they even know that? So do we even need, I, I don't 

**Monica Harvey (Title officer):** think we need a wire fee though. 

**Jay Goodman (Developer):** Oh, either. Well, the wire fee would probably be baked into the back end. I, 

**Monica Harvey (Title officer):** we don't charge a wire fee to the sellers. 

**Jay Goodman (Developer):** Okay. So 500,000. Uh, payoff is two 80, um, 40,000 for the second. Um, we're not gonna put a wire fee in or we'll just put zero for right now.

Zero for this. And again, some of this stuff was based on like the net seller sheet example that John gave me. So why would there, why would this, what's this owner's policy thing? Or what do you think that might be? 

**Monica Harvey (Title officer):** What that is is asking if they have a, an owner's policy from when they purchased it, because then they would get a discount.

**Jay Goodman (Developer):** So we should probably 

**Jenna Petrie (Title Officer):** take that off. 

**Jay Goodman (Developer):** Either take it off or specify it. 

**Monica Harvey (Title officer):** Yes, I would recommend taking it off. I was always under the like mindset of don't try to make your net sheets as cheap as they can be. You know what I mean? Like be realistic with the pricing on your [00:05:00] net sheets. So they're not mad when you're closed and it's a couple hundred dollars more because 

**Jay Goodman (Developer):** of, totally understandable.

All right, so when do we want to close? We wanna close oh 6 0 1 20 26 and calculate.

Now this is based on like. Very little information in here, and I guess that's where you guys need to come in

because this means nothing to me. Like this makes no sense to me whatsoever. Mm-hmm.

**Monica Harvey (Title officer):** Okay. So based upon the county is gonna determine our fees as well, can you have something in the back end that links, like say if it pulls like Cuyahoga County address. It's gonna have a different fee scheduled and 

**Jay Goodman (Developer):** yes, so if we go back to our, our dashboard here,

and here's our fee configuration. So

we've got conveyance fees, we've got tax rates, we've got property value tiers. Title, closing fees, title exam fees, and any miscellaneous static fees. 

**Jenna Petrie (Title Officer):** Mm-hmm. 

**Jay Goodman (Developer):** So what, what would I put [00:06:00] in each one of these 

**Monica Harvey (Title officer):** conveyance fees going to be based off of the dollar amount and the counties, because counties are different amounts, like Medina's, $3 per thousand.

Cuyahoga is $4 per thousand. 

**Jay Goodman (Developer):** So when I add a new, so let's add a new, I'm gonna delete this one and let's just add a new conveyance fee based on what you're telling me. 

**Monica Harvey (Title officer):** Okay. 

**Jay Goodman (Developer):** So Medina, Ohio, is it a flat is, in other words, when we're adding a new fee, are these correct? Based on what you're telling me? Or do I need to add different fields here?

**Monica Harvey (Title officer):** Um, I'm not sure what's I like, can you break down $3 per thousand percent? 

**Jay Goodman (Developer):** Sure. 

**Monica Harvey (Title officer):** If you can tell me what that percent is, then that's what would go in there. 

**Jay Goodman (Developer):** But I don't, is it a.

So

a conveyance fee, is it fair to state that this conveyance fee would be three for Medina would be $3 per every thousand dollars? Across the [00:07:00] board. Doesn't matter if it's a million dollar sale Correct. Or, or a $20,000 sale. 

**Monica Harvey (Title officer):** Correct. 

**Jay Goodman (Developer):** So then really this should say dollar amount per thousand. 

**Monica Harvey (Title officer):** Yes. Mm-hmm. 

**Jay Goodman (Developer):** Okay.

So we need to change this. The conveyance fee to all this should say is, is. $3 per every thousand dollars of the sale price. 

**Monica Harvey (Title officer):** Yes. Paid by the seller. They pay that entirely. 

**Jay Goodman (Developer):** Okay, so then this here that says on the add new fee module here, seller, so we're gonna get rid of fee percentage and flat fee, and the seller's percentage would be a hundred percent.

Would it ever change? 

**Monica Harvey (Title officer):** No. 

**Jay Goodman (Developer):** No matter what county? 

**Monica Harvey (Title officer):** No. 

**Jay Goodman (Developer):** So would do we even need that? 

**Monica Harvey (Title officer):** Unless negotiated. 

**Jay Goodman (Developer):** Okay. But we're, are we even at that point when they're looking for a net seller sheet? Mm-hmm. Because that all this is, is would basically be like a good faith estimate for [00:08:00] title. Is that effectively what this is?

**Monica Harvey (Title officer):** Yes. 

**Jay Goodman (Developer):** Okay. And a good faith estimate is gonna be different than the final. 

**Monica Harvey (Title officer):** Yes. Mm-hmm. 

**Jay Goodman (Developer):** Now we're, now we're moving. Okay, good. Um, so

let's approach this from the standpoint that this is just for our customers. Okay. Um, and then. After we're done with kind of establishing that workflow, then maybe we can talk about, if it were more generic, it's like a, as like a tool that we could put that says, Hey, calculate your net seller sheet on the fly.

Right. You know, but, uh, you know, there's a disclaimer that's like, you know, this is just simply for, uh, you know. Uh, example, use, you know, and, and this doesn't tie us to any numbers, which we probably need to have that Yes. Disclaimer on there anyways, somewhere. Okay. So are we good on conveyance fees then?

Yes. Okay. 

**Monica Harvey (Title officer):** And I can give you like per counties for Ohio. 

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** Because they do change. 

**Jay Goodman (Developer):** Okay. Okay.

All [00:09:00] right. So what about. Okay, so tax rates are what they're gonna be, right? They're that O Ohio or you know it's gonna be again by county, right? 

**Jenna Petrie (Title Officer):** Yeah. 

**Jay Goodman (Developer):** So it would,

so why do I need a tax type of either property tax or sales tax? 

**Monica Harvey (Title officer):** We don't, 

**Jay Goodman (Developer):** so we just need sales tax. 

**Monica Harvey (Title officer):** We just need 

**Jay Goodman (Developer):** property tax. 

**Monica Harvey (Title officer):** Property tax, yeah. 

**Jay Goodman (Developer):** So then why would there be a rate for property tax? 

**Monica Harvey (Title officer):** Because most counties are, they're technically, they have a rate at which they're taxed at, and you can go in and look at the county breakdown for their rate.

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** I would recommend having them fill in, like put a box that says like annual taxes, have them put in their own annual taxes. 

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** I don't feel there's any real need. 

**Jay Goodman (Developer):** So have the, the, let's call, so just for the sake of this discussion, let's call the person using, that's gonna fill out the net seller.

Mm-hmm. We're gonna call them the end user, and then we're gonna call us. That would be [00:10:00] facilitating the, the system, the admins. Okay. Okay. So. By the way, I hope I don't sound like I'm being condescending. I, I'm just trying for clarification. Mm-hmm. And also because I'm gonna feed this into my AI to, to interpret.

So that's why I'm kind of over-explaining it's not you guys. Okay. So getting back to, um, so then on, on this backend, do we need tax rates if we're gonna have them. We do not need tax rates here. 

**Monica Harvey (Title officer):** No. But we need something that will compute the taxes based upon that tax rate and the closing date, if that makes, or not the tax rate or like the annual tax amount, and then like closing dates.

**Jay Goodman (Developer):** Understood. Right. Understood.

Right. Because if you paid your taxes like second half or whatever, I, I. That, that doesn't matter. So if we go back to our calculator in the fin, it probably in the financial information, you know, maybe instead of wire fee, we have [00:11:00] 

**Monica Harvey (Title officer):** annual taxes, annual tax amount. Mm-hmm. 

**Jay Goodman (Developer):** Annual taxes, and then how much they paid.

Because that makes a difference on what, right? 

**Monica Harvey (Title officer):** It does and it doesn't because we are in arrears an entire year. 

**Jay Goodman (Developer):** Right. 

**Monica Harvey (Title officer):** So most people like, yes, they may have paid like, they're like, I just paid taxes. Well, you did, but you just paid the first half 

**Jay Goodman (Developer):** of 

**Monica Harvey (Title officer):** 2025. 

**Jay Goodman (Developer):** Right? Understood. 

**Monica Harvey (Title officer):** So that's where, in my opinion, nut sheets for sellers in the state of Ohio get really tricky and why people have.

Issues with them is 'cause they, they have no idea about that side of it. You know what I mean? They don't really understand and that's hard to bake into a program. 

**Jay Goodman (Developer):** Well, and we would have to ask those questions because there's also do, do you pay, do you escrow your taxes or do you pay them? Like on my property that I have in Medina, I, we pay.

I, I we pay separate. We don't escrow. Does [00:12:00] that matter? Like we would need to know, like if you escrow. 

**Monica Harvey (Title officer):** No, we don't. Only because for the most part, when they escrow, we still hold taxes. Like so say it's tax time or whatever. 

**Jay Goodman (Developer):** Yeah. 

**Monica Harvey (Title officer):** We still hold taxes and potentially pay taxes. We do not leave that up to the lender.

**Jay Goodman (Developer):** Okay. So what do we need to put on the financial information section in the calculator for taxes? In your opinion

and go 

**Monica Harvey (Title officer):** think we need an annual tax, like January to, you know, December 30th, so they can pick, you know what I mean? We'll have it start at the first and calculate through their closing date. Those will be prorations. That is always going to be prorated. 

**Jay Goodman (Developer):** So would we have a, A, so would we have a field here that says.

Annual taxes and my annual taxes are $8,000. 

**Monica Harvey (Title officer):** Mm-hmm. 

**Jay Goodman (Developer):** And then when I pick the closing date in the background, it's going to calculate the [00:13:00] prorated amount from whenever, whenever January 1st was of. Good last year or the current year, I guess it doesn't really matter to that date, right? So in this case it doesn't, it, it doesn't necessarily matter calculation wise if, if I put in a closing date of June 1st, 2026, we simply calculate the prorated amount from January.

To June, June 1st, correct? 

**Monica Harvey (Title officer):** Yes. 

**Jay Goodman (Developer):** That is a correct statement. 

**Monica Harvey (Title officer):** That is correct. Okay. 

**Jay Goodman (Developer):** Okay. Alright, so we're good on taxes. 

**Monica Harvey (Title officer):** I have another question. 

**Jay Goodman (Developer):** Sure. Please. 

**Monica Harvey (Title officer):** Can we make it automatically, like put a line for a charge that like holds 50% of that amount and have it state that it's a hold

**Jay Goodman (Developer):** all the time? For every, for every net seller. 

**Monica Harvey (Title officer):** I mean, a lot of times, yeah. 

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** What do you 

**Jay Goodman (Developer):** think? Is there a circumstance? I think so. Is there a circumstance where that wouldn't happen?

**Monica Harvey (Title officer):** If they're [00:14:00] very on top of it Financially. 

**Jay Goodman (Developer):** And how many of your customers, percentage wise, are on top of it? 

**Monica Harvey (Title officer):** 3%. 

**Jay Goodman (Developer):** Okay. I, I would, I would just keep it as a, as a static, 

**Monica Harvey (Title officer):** I would, and hold like 50% of that annual, 'cause like currently I'm paying like second half of 20, 25 taxes, so, you know what I mean? So a seller, they're seeing that as a deduction along with prorations from January 1st through closing.

**Jay Goodman (Developer):** Okay.

Okay, so when we make our calculations, we are going to, based on the input of the tax dollar amount in the financial information of the calculator, the formula is going to be the prorated amount. Against from, sorry. The formula will be the prorated amount from January to whenever that closing date is, but there will also be a 50% hold.

That will be noted in [00:15:00] the sheet, the final sheet. Now what is, so is that a line item? 

**Monica Harvey (Title officer):** Yes. 

**Jay Goodman (Developer):** Okay. So then we would have taxes and the prorated amount, let's say, well, if it's $8,000, let's just say that the calculation is $4,000 and then 50%. So you would add 50% of that 4,000, which would be another 2000. For a total of $6,000?

Is that 

**Monica Harvey (Title officer):** No. What I would do is have the prorations be one line item, 

**Jay Goodman (Developer):** okay. 

**Monica Harvey (Title officer):** In an amount, and have a second line item that says like property tax currently due, and then put the 50% of the entire annual amount, so it'll be 50% of that 8,000. Okay.

**Jay Goodman (Developer):** How, how, how, what is the difference between the prorated amount that they pay and the 50% line item that we're talking about,

**Monica Harvey (Title officer):** the prorated amount? Will be [00:16:00] for taxes for the current tax year. So the year that we're currently in, that won't come due and payable until the following year. 

**Jay Goodman (Developer):** I understand that. I'm thinking of, think about it from a standpoint of the final report, right. And you know how you calculate in these numbers.

**Monica Harvey (Title officer):** Mm-hmm. 

**Jay Goodman (Developer):** So what I'm saying is, and I think we're close here, I'm just, I'm missing one. I'm missing X, so you're telling me. I put in $8,000 for my total taxes. 

**Monica Harvey (Title officer):** Mm-hmm. 

**Jay Goodman (Developer):** And based on that system calculates the prorated amount from January 1st of that year to the closing date that we have in the financial information section.

That's one line item. Then the next line item you're saying is a 50% holdback. Which is a flat 50% of the, of, of the dollar amount that, that the end user inputted [00:17:00] into total taxes for the year. 

**Monica Harvey (Title officer):** Yes. 

**Jay Goodman (Developer):** Okay. So if, if on this line item for the prorated is. $3,845 and 12 cents, and the next line is $4,000. Is that a calculation?

That's what I'm asking is what are those two numbers? What, what? What do they serve in the grand calculation of the net seller sheet 

**Monica Harvey (Title officer):** Debits. 

**Jay Goodman (Developer):** So the 50% is going to be. A a a minus or is it going to be a plus? It's gonna a debit. 

**Monica Harvey (Title officer):** These are both gonna be subtracted from the seller. They don't get any of this.

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** The buyer gets the proration credit for the year we're currently in. The county gets any taxes currently due. 

**Jay Goodman (Developer):** Okay. Okay. All right. Are we good on this? 

**Monica Harvey (Title officer):** I am. 

**Jay Goodman (Developer):** Hey, can, can you, Jenna, maybe quit dominating the conversation over here 

**Monica Harvey (Title officer):** just a smidge. 

**Jay Goodman (Developer):** She deals with 

the 

**Monica Harvey (Title officer):** taxes. I don't, I explain taxes every day.

**Jay Goodman (Developer):** Okay. Um, okay. [00:18:00] So back to the dashboard here. When we're adding a new fee, it's just gonna be the county name

and the state, and. Well wait, no, we, we don't need any of this. We don't need to configure the tax rate based on what we just said. So we need to get rid of tax rates in the fee configuration section completely. Are we agreed upon that? 

**Monica Harvey (Title officer):** Yeah. 'cause it's not a rate. 

**Jay Goodman (Developer):** Okay. Let's talk about property value tiers.

So. I think this is what I put in for John, but again, let's just go through this like we're adding a new one. So the way I understand this is whatever the tier name is, the minimum price, the max price, and what the rate is. 

**Monica Harvey (Title officer):** The rate of what? 

**Jenna Petrie (Title Officer):** Yeah. Is this for like title insurance? 

**Jay Goodman (Developer):** I think so. 

**Jenna Petrie (Title Officer):** Okay. 

**Jay Goodman (Developer):** So number one, this should say title insurance.

Title insurance calculations. Because title insurance calculations are not, are just flat rate based, right? Or not [00:19:00] flat rate, but percentage based, not county based. 

**Monica Harvey (Title officer):** Correct. Yeah, 

**Jay Goodman (Developer):** but it's like, isn't it? Isn't it like, okay, for your first a hundred thousand, it's, I'm gonna go my book X dollars. What's that?

**Jenna Petrie (Title Officer):** I'm gonna go grab a book and I'll show you. 

**Jay Goodman (Developer):** Okay? Mm-hmm. Is it, so from zero to a hundred is X dollars per thousand from a hundred thousand to $250,000 is that's not how that works? 

**Monica Harvey (Title officer):** No. 

**Jay Goodman (Developer):** Okay. So how does it work? 

**Monica Harvey (Title officer):** It goes up every thousand. So it's not blocked in like, you know, a hundred thousand increments.

She's getting her book. 

**Jay Goodman (Developer):** Okay. It's 

**Monica Harvey (Title officer):** gonna be easier to see it than 

**Jay Goodman (Developer):** Okay.

Okay. So,

so actually yeah, it kind of does. Because here we've got up to, but we've got, so, 

**Monica Harvey (Title officer):** but that ends. 'cause once you get to a certain amount, then it goes up every 

**Jay Goodman (Developer):** Ah, 

**Monica Harvey (Title officer):** okay. That's what I was,

**Jay Goodman (Developer):** so the question is, is it based on policy or is it based on policy? Is it based on percentage? And how often [00:20:00] do these change? So we're looking at the schedule of rates for title insurance in Ohio, and I'm looking at the FNF Agency operations schedule of rates for title insurance, Ohio. So the question is, is this that you're aware of?

Is this something that's available in like a digital format? Like, is there a spreadsheet somewhere? 

**Monica Harvey (Title officer):** I, I'm sure, yeah, a hundred percent sure that 

**Jay Goodman (Developer):** okay. 

**Monica Harvey (Title officer):** There is, 

**Jay Goodman (Developer):** because I would just say we would just feed this into there. Yes. Mm-hmm. That would just automatically calculate it. So then,

because uh, yeah, that would be, that would be insane.

Hmm. Okay, so action item would be, I need to find, I either need to find it or I need to like scan in this entire book and 

**Jenna Petrie (Title Officer):** I can try and get you on. 

**Monica Harvey (Title officer):** Yeah, I'm sure we have a digital copy somewhere. Yeah. Okay. There's no way we don't. 

**Jay Goodman (Developer):** Okay. 

**Jenna Petrie (Title Officer):** I don't think we have one of the new one yet. 

**Monica Harvey (Title officer):** That could be, because it's 

**Jenna Petrie (Title Officer):** just changed.

**Monica Harvey (Title officer):** Yeah. These just changed. So we'll have a while with this [00:21:00] fee schedule. 

**Jenna Petrie (Title Officer):** Mm-hmm. 

**Jay Goodman (Developer):** Yeah. 

**Monica Harvey (Title officer):** They don't change very often. 

**Jay Goodman (Developer):** Okay. And we could even set it up where it could be imported in and then, I don't know, maybe we just have to. I mean, they would obviously have to let you know 

**Monica Harvey (Title officer):** Yeah. 

**Jay Goodman (Developer):** When they make changes, so.

Mm-hmm. Whenever there were changes, we would just have to reimport. 

**Monica Harvey (Title officer):** This is the first time I've seen it go up and I got in in 2019. 

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** So if that gives you any, 

**Jay Goodman (Developer):** okay. So this, okay, so then.

So what about title closing fees?

**Monica Harvey (Title officer):** What do you mean title? Closing fees? Like our charges? 

**Jay Goodman (Developer):** I think so. So county name, state and fee amount. 

**Monica Harvey (Title officer):** Okay. So like. Our normal counties are 3 25 for like the title search. 

**Jenna Petrie (Title Officer):** So that'd be like Medina Summit, 

**Monica Harvey (Title officer):** but that's gonna be title exam fees.

**Jay Goodman (Developer):** Okay. Well let's s, do you wanna move to title exam fees and then we could address this? So what I did is I added the static fees, which could be. Various different fees that aren't necessarily listed. Are there separate [00:22:00] title and escrow fees? Like do we need a tab for title closing fees and escrow closing fees, or.

Do we simplify it? I 

**Monica Harvey (Title officer):** think we simplify it. Sim like make it simple because there's no reason to have two. Mm-hmm. 

**Jay Goodman (Developer):** So we just have, or we could just call it title and escrow fees. 

**Monica Harvey (Title officer):** Yeah. 

**Jay Goodman (Developer):** And that's it. 

**Monica Harvey (Title officer):** Yeah. 

**Jay Goodman (Developer):** Okay. So which one of these are we getting rid of or updating between title closing fees and title exam fees.

**Monica Harvey (Title officer):** Get rid of title exam fees. We can put that all in. Title closing fees. 

**Jay Goodman (Developer):** Okay. So we're in title closing fees. 

**Monica Harvey (Title officer):** The only thing that I can see making a difference is our title. Closing Fees don't Necessarily Change Via County only. Our title exam fees change via County.

No, I lied. I lied. Just kidding. Scratch that. 

**Jay Goodman (Developer):** It is scratched. Okay, so if I were to add a new title, closing fee, I would simply put the county name in. Mm-hmm. Ohio and what we charge. 

**Monica Harvey (Title officer):** Yes. 

**Jay Goodman (Developer):** So this, so the title closing fees is good? 

**Monica Harvey (Title officer):** Yeah. 

**Jay Goodman (Developer):** Okay. Um, [00:23:00] and is, does title exam fees the same as the title closing fees?

Is that what you're telling me? 

**Monica Harvey (Title officer):** Yeah. 

**Jay Goodman (Developer):** Okay, so we can get rid of title exam fees? 

**Monica Harvey (Title officer):** I think so. I think so. Yeah. I think they all go under one section. 

**Jay Goodman (Developer):** Okay. And then for the static fees. So that's where we would have our wire transfer, 

**Monica Harvey (Title officer):** deed prep. 

**Jenna Petrie (Title Officer):** Deed prep. We should probably change that to a hundred. Shoot high.

**Jay Goodman (Developer):** And again, you guys will have access to this. You can go in here and do all this stuff. You can change all this. So if you need to go in and and update that, you can. Okay. Any of that stuff.

And then as, okay, so am I missing anything else on here? 

**Monica Harvey (Title officer):** Commission. 

**Jenna Petrie (Title Officer):** Commission? 

**Jay Goodman (Developer):** Where would that go? 

**Monica Harvey (Title officer):** I don't know. 

**Jenna Petrie (Title Officer):** We'd probably need a new tab. 

**Monica Harvey (Title officer):** That's gonna be a calculation. 

**Jay Goodman (Developer):** Commission. 

**Monica Harvey (Title officer):** Mm-hmm. 

**Jay Goodman (Developer):** Your commission or 

**Monica Harvey (Title officer):** No, the agent. So they have a realtor. 

**Jay Goodman (Developer):** Mm-hmm. 

**Monica Harvey (Title officer):** And say the realtor's charging 'em 4%. 

**Jay Goodman (Developer):** So wouldn't that be something that they would enter in on the, on the calculation form the [00:24:00] realtor's commission?

**Monica Harvey (Title officer):** Yeah. We probably need to add that to that. As, and I would have 'em at NR percent. 

**Jenna Petrie (Title Officer):** Yeah. 

**Jay Goodman (Developer):** And it for the 

**Monica Harvey (Title officer):** Or financial. 

**Jay Goodman (Developer):** Or financial, like, uh, realtor percentage. Realtor percentage commission percentage. 

**Monica Harvey (Title officer):** Yeah. 

**Jay Goodman (Developer):** Yeah. So realtor, so we're gonna add to the financial information on the net proceeds calculator. Uh. Uh, realtor or agent 

**Monica Harvey (Title officer):** commission Percentage.

**Jay Goodman (Developer):** Agent commission percentage. Okay. 

**Monica Harvey (Title officer):** Mm-hmm. 

**Jay Goodman (Developer):** Are we getting rid of that owner's policy? No. We decided, we, we, we discussed that, that we were gonna, I think we're 

**Monica Harvey (Title officer):** gonna get rid of it. I think we need 

**Jenna Petrie (Title Officer):** to take, yeah. 

**Jay Goodman (Developer):** Oh, yes. Okay. We get rid of that. Yeah. Okay. 

**Monica Harvey (Title officer):** And wire fee, we're taking off. Right? 

**Jay Goodman (Developer):** Right. 

**Monica Harvey (Title officer):** Okay. 

**Jay Goodman (Developer):** Right.

So. 

So based on the information that we just came across with in regards to the title insurance, we initially said that we should pull [00:25:00] that, we should scrap the, the title insurance tiers, but in fact, we are not gonna scrap them because we now understand how the calculation works. I just. Well, actually we just have to feed in those calculations based on, so if we go to property value tiers in the fee configuration,

so tier one would be zero to $250,000 and it this, instead of it being a rate, it just needs to be. That $5 and 80 cents 

**Monica Harvey (Title officer):** per thousand. 

**Jay Goodman (Developer):** Per thousand. But we just have to have the system when it's, when it's calculating. Know that the first 200, if, if it's a, if it's a [00:26:00] $750,000 price, the first $250,000 is, is calculated at the tier one rate.

The second $250,000 is at the. Or, or whatever the tiers are at that rate. And then the third, all the way until it exhausts, it goes through those tiers, and then that's the calculation. 

**Monica Harvey (Title officer):** Yes, I,

**Jay Goodman (Developer):** yeah, 

**Monica Harvey (Title officer):** I know. 

**Jay Goodman (Developer):** Okay. 

**Monica Harvey (Title officer):** I'm not shaking my head no, you just, this whole thing, 

**Jay Goodman (Developer):** you were looking at me like I'm a weirdo. But that's a whole different thing. And this, so the, but the other thing too here that is, I think in this fee, I think it has to have, I think we have to have owner's policy, homeowner's policy, and standard loan policy.

Because they're, [00:27:00] they're, they're separate. 

**Monica Harvey (Title officer):** I disagree because this is a seller's net sheet. Mm-hmm. So they will only be paying 50% of the standard policy. 

**Jay Goodman (Developer):** So w we're only looking at the owner's policy and that's it. Yes?

**Monica Harvey (Title officer):** Yes. 

**Jay Goodman (Developer):** Nothing else. This, this may, this does not matter, 

**Monica Harvey (Title officer):** not to us, for 

**Jay Goodman (Developer):** this 

**Monica Harvey (Title officer):** use. 

**Jay Goodman (Developer):** So all we need is this, this, this calculation.

**Monica Harvey (Title officer):** Yes. Mm-hmm. 

**Jay Goodman (Developer):** Perfect. Alright. Anything else that you would like to add? 

**Monica Harvey (Title officer):** I don't think so. No. 

**Jay Goodman (Developer):** All right. Thank you for your time. 



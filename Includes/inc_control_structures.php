<?php include("inc_home_links_bar.php"); ?>

<div style="padding: 20px; line-height: 1.6; color: #DAA520;">
    <h2 style="color: #8B0000; border-bottom: 2px solid #DAA520; padding-bottom: 10px;">Conditional Statements and Looping Structures</h2>

    <a id="if_else"></a>
    <h3 style="color: #8B0000;">If-Else Statement</h3>
    <p>
        This all-in-one form prompts the user to enter a 4-digit birth year, which is validated for numeric input. The browser displays the user's Chinese zodiac sign and the associated zodiac image using an if-else statement. The script demonstrates conditional logic by evaluating the zodiac index calculated from the birth year and selecting the appropriate animal sign through a series of if, else-if,else conditions. Additionally, the script tracks statistics by storing visitor counts for each birth year entered in separate text files.
    </p>
    <p>
        <a href="BirthYear_ifelse.php" style="color: #D4D4D4; font-weight: bold;">Test Script</a>
        <a href="ShowSourceCode.php?source_file=BirthYear_ifelse.php" style="color: #D4D4D4; font-weight: bold; margin-left: 20px;">View Source Code</a>
    </p>
    
    <hr style="border: 1px solid #DAA520; margin: 30px 0;" />

    <a id="switch"></a>
    <h3 style="color: #8B0000;">Switch Statement</h3>
    <p>
        This script performs the same functionality as the if...else version but uses a switch statement instead of nested if...elseif conditions. The switch statement evaluates the zodiac index and matches it to one of twelve cases, each representing a different Chinese zodiac animal. This approach demonstrates how switch statements can provide a cleaner, more readable alternative to long chains of if...else statements when evaluating a single variable against multiple possible values. Like the if...else version, this script also validates user input and maintains visitor statistics.
    </p>
    <p>
        <a href="BirthYear_switch.php" style="color: #D4D4D4; font-weight: bold;">Test Script</a>
        <a href="ShowSourceCode.php?source_file=BirthYear_switch.php" style="color: #D4D4D4; font-weight: bold; margin-left: 20px;">View Source Code</a>
    </p>
    
    <hr style="border: 1px solid #DAA520; margin: 30px 0;" />
    
    <a id="while_loop"></a>
    <h3 style="color: #8B0000;">While Loop</h3>
    <p>
        This script creates a comprehensive table displaying all twelve Chinese zodiac signs with their corresponding years from 1912 to the present using a while loop. The while loop continues iterating through years, calculating which zodiac animal corresponds to each year based on the 12-year cycle. The script demonstrates how while loops can efficiently process sequential data when the number of iterations depends on a condition rather than a predetermined count. Each zodiac animal is displayed with its image in the column headers, and the years are organized in rows beneath their respective signs.
    </p>
    <p>
        <a href="Chinese_Zodiac_while_loop.php" style="color: #D4D4D4; font-weight: bold;">Test Script</a>
        <a href="ShowSourceCode.php?source_file=Chinese_Zodiac_while_loop.php" style="color: #D4D4D4; font-weight: bold; margin-left: 20px;">View Source Code</a>
    </p>
    
    <hr style="border: 1px solid #DAA520; margin: 30px 0;" />

    <a id="for_loop"></a>
    <h3 style="color: #8B0000;">For Loop</h3>
    <p>
        This script generates the same zodiac year table as the while loop version, but implements it using a for loop structure. The for loop provides a more compact syntax for iteration when the start point, end point, and increment are all known in advance. This script demonstrates how for loops are particularly well-suited for counting operations and processing arrays or sequences of data. By comparing this implementation with the while loop version, you can see how different loop structures can accomplish the same task with subtle differences in code organization and readability.
    </p>
    <p>
        <a href="Chinese_Zodiac_for_loop.php" style="color: #D4D4D4; font-weight: bold;">Test Script</a>
        <a href="ShowSourceCode.php?source_file=Chinese_Zodiac_for_loop.php" style="color: #D4D4D4; font-weight: bold; margin-left: 20px;">View Source Code</a>
    </p>
</div>
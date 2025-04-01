#!/bin/bash
set -x  # Enable debug mode to print each command before executing it

# Extract all line-rate values from the Cobertura coverage XML file
values=$(grep -oP 'line-rate="\K[0-9.]+(?=")' coverage/maarch-courrier/cobertura-coverage.xml)

# Convert the extracted values into an array
values_array=($values)

# Initialize sum and count variables
sum=0
count=0

# Iterate over each line-rate value and sum them up
for value in "${values_array[@]}"; do
    sum=$(echo "$sum + $value" | bc)
    count=$((count + 1))
done

# Calculate the average coverage percentage
if [ $count -gt 0 ]; then
    average=$(echo "$sum / $count" | bc -l)
    coverage_percentage=$(printf "%.2f" $(echo "$average * 100" | bc))
    # Replace comma with a dot if necessary (ensuring proper decimal format)
    coverage_percentage=$(echo $coverage_percentage | sed 's/,/./g')
    echo "Coverage: $coverage_percentage%"
    # Export the coverage percentage as a GitLab CI environment variable
    echo "CI_JOB_COVERAGE=$coverage_percentage" > src/frontend/test/karmajs/job-coverage.env
else
    echo "Coverage: 0%"
    echo "CI_JOB_COVERAGE=0" > src/frontend/test/karmajs/job-coverage.env
fi

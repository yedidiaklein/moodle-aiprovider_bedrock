# Amazon Bedrock API Provider
The Amazon Bedrock API Provider is the [Amazon Bedrock](https://aws.amazon.com/bedrock/) Moodle [AI subsystem](https://docs.moodle.org/503/en/AI_subsystem) provider, thus enabling the usage of Amazon Bedrock API on AWS and leveraging the multiple AI models it offers, including Anthropic [Claude](https://www.anthropic.com/claude).

by [Meeple](https://www.meeplesrl.it/)

## Versions

| Moodle | Branch | Plugin release |
|---|---|---|
| 5.0 – 5.3 | `MOODLE_503_STABLE` (this branch) | 2.x |
| 4.5 | `main` | 1.x |

Moodle 5.0 changed the AI subsystem to provider *instances*, so the 1.x releases do not install on Moodle 5.x.

**Please note**: you do need a paid subscription with AWS in order to connect this service with Moodle.

## Why Amazon Bedrock?

Amazon Bedrock offers significant advantages for European universities seeking to leverage AI while maintaining strict GDPR compliance. While providers like OpenAI may offer EU data storage options, Bedrock provides a fundamentally different architecture where all data remains within the university's own AWS account and is never transmitted to foundation model providers such as Anthropic, Cohere, or others. This means that sensitive student and research data never leaves the institution's controlled environment, providing an additional layer of data sovereignty that goes beyond geographic storage requirements. Bedrock's enterprise-grade infrastructure offers granular control over data handling, built-in privacy safeguards, comprehensive audit trails, and the ability to implement data retention policies that align with GDPR's "right to be forgotten" requirements. For educational institutions handling sensitive personal data, this contained approach significantly simplifies GDPR compliance by eliminating third-party data sharing concerns entirely, while still providing access to state-of-the-art foundation models through AWS's secure, scalable infrastructure that universities can fully control and audit.

## Installation

Unzip the plugin into `ai/provider/bedrock` (`public/ai/provider/bedrock` on Moodle 5.1+), or install the ZIP from *Site administration > Plugins > Install plugins*, then complete the upgrade from *Site administration > Notifications*.

Then create an instance in *Site administration > General > AI > AI providers > Create a new provider instance* and choose **Amazon Bedrock API provider**. When upgrading a site from Moodle 4.5, the existing plugin settings are converted into a provider instance automatically.

### Authentication

- **Access key and secret** (default): the key of an IAM user allowed to invoke the Bedrock models.
- **Use the EC2 instance IAM role**: no keys are stored in Moodle. The plugin uses the AWS default credential chain: the IAM role attached to the EC2 instance running Moodle (instance profile), an ECS/EKS task role, or the AWS environment variables. The EC2 instance must be able to reach its metadata service (IMDSv2; set the hop limit to 2 when Moodle runs in a container).

Minimal IAM policy for the user or role:

```json
{
  "Version": "2012-10-17",
  "Statement": [{
    "Effect": "Allow",
    "Action": ["bedrock:InvokeModel"],
    "Resource": [
      "arn:aws:bedrock:*::foundation-model/*",
      "arn:aws:bedrock:*:<account-id>:inference-profile/*"
    ]
  }]
}
```

### Settings

- **Instance**: authentication, AWS region, and optional site-wide / per-user rate limits.
- **Actions** (generate text, summarise text, explain text, generate image): the model and the system instruction of each action, from the instance's action settings.

The region must match the model: *eu.* inference profiles work only from EU regions (e.g. eu-west-1), *us.* profiles only from US regions.

Please remember to enable the models from *Bedrock configurations > Model access* in the selected region.

You need to provide the AWS region and the [models](https://docs.aws.amazon.com/bedrock/latest/userguide/models-supported.html) to use for every specific Action.

![main settings](https://github.com/user-attachments/assets/7de1082f-ad7d-405f-a4c7-da30d206b1fe)

## Tested models

Amazon Bedrock [Foundation models](https://docs.aws.amazon.com/bedrock/latest/userguide/models-regions.html) need to be enabled from Bedrock console.

We tested US and EU regions that provide models in Amazon Bedrock, including the latest Anthropic Claude Sonnet 4.6 and Amazon Nova Canvas:
- eu-west-1
    - eu.anthropic.claude-sonnet-4-6 *(default)*
    - eu.anthropic.claude-sonnet-4-5-20250929-v1:0
    - eu.anthropic.claude-haiku-4-5-20251001-v1:0
    - eu.anthropic.claude-sonnet-4-20250514-v1:0
    - eu.anthropic.claude-3-7-sonnet-20250219-v1:0
    - amazon.nova-canvas-v1:0 (Image)
- eu-central-1
    - eu.anthropic.claude-sonnet-4-6
    - eu.anthropic.claude-sonnet-4-5-20250929-v1:0
    - eu.anthropic.claude-sonnet-4-20250514-v1:0
    - eu.anthropic.claude-3-7-sonnet-20250219-v1:0
- eu-west-3
    - eu.anthropic.claude-sonnet-4-6
    - eu.anthropic.claude-sonnet-4-5-20250929-v1:0
    - eu.anthropic.claude-sonnet-4-20250514-v1:0
    - eu.anthropic.claude-3-7-sonnet-20250219-v1:0
- us-east-1
    - us.anthropic.claude-sonnet-4-6
    - us.anthropic.claude-sonnet-4-5-20250929-v1:0
    - us.anthropic.claude-sonnet-4-20250514-v1:0
    - us.anthropic.claude-3-7-sonnet-20250219-v1:0
    - us.anthropic.claude-3-5-haiku-20241022-v1:0
    - amazon.nova-canvas-v1:0 (Image)
- us-west-2
    - us.anthropic.claude-sonnet-4-6
    - us.anthropic.claude-sonnet-4-5-20250929-v1:0
    - us.anthropic.claude-sonnet-4-20250514-v1:0
    - us.anthropic.claude-3-7-sonnet-20250219-v1:0
    - anthropic.claude-3-5-haiku-20241022-v1:0

**Note**: models starting with *us.* or *eu.* use a cross-region inference to increase throughput and improve resiliency by routing the model's requests across multiple AWS Regions during peak utilization bursts. In particular, with respect to GDPR compliance, *eu.* cross-region inference routes requests to European regions.

**Note**: text generation and summarisation actions use a default `max_tokens` of **2048**. This can be raised up to 16,384 for Claude Sonnet 4.x models if longer responses are needed (requires editing the source).

## Changelog

- **2.0.3** – Read every text block of the Claude reply (empty text in the editor before); an empty or unreadable reply is now reported as an error with the start of the raw response.
- **2.0.2** – Don't send `temperature` to Claude models: newer ones (e.g. Claude Sonnet 4.6) reject it (ValidationException "temperature is deprecated for this model").
- **2.0.1** – Show the AWS error (code and message) when a request fails, instead of a PHP TypeError on Moodle 5.x. Log the model used.
- **2.0.0** – Moodle 5.0 – 5.3: provider instances, explain text action, IAM role via the AWS default credential chain, automatic migration of 4.5 settings.
- **1.3.0** – Moodle 4.5: EC2 instance IAM role authentication.

## License

2025 Meeple srl [https://www.meeplesrl.it](https://www.meeplesrl.it/)

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

You should have received a copy of the GNU General Public License along with this program. If not, see [http://www.gnu.org/licenses/](http://www.gnu.org/licenses/).

